<?php
declare (strict_types=1);

namespace App\Controller\Admin\API\Shop;

use App\Controller\Admin\Base;
use App\Entity\Query\Delete;
use App\Entity\Query\Get;
use App\Entity\Query\Save;
use App\Interceptor\Admin;
use App\Interceptor\PostDecrypt;
use App\Model\Item as Model;
use App\Service\Common\Query;
use App\Service\Common\Ship;
use App\Validator\Common;
use Hyperf\Database\Model\Builder;
use Hyperf\Database\Model\Relations\HasMany;
use Hyperf\Database\Model\Relations\HasOne;
use Kernel\Annotation\Inject;
use Kernel\Annotation\Interceptor;
use Kernel\Annotation\Validator;
use Kernel\Context\Interface\Response;
use Kernel\Exception\JSONException;
use Kernel\Exception\RuntimeException;
use Kernel\Waf\Filter;

#[Interceptor(class: [PostDecrypt::class, Admin::class], type: Interceptor::API)]
class Item extends Base
{

    #[Inject]
    private Query $query;

    #[Inject]
    private \App\Service\User\Item $item;

    #[Inject]
    private Ship $ship;

    /**
     * @return Response
     * @throws RuntimeException
     */
    #[Validator([
        [Common::class, ["page", "limit"]]
    ])]
    public function get(): Response
    {
        $map = $this->request->post();
        $get = new Get(Model::class);
        $get->setWhere($map);
        $get->setPaginate((int)$this->request->post("page"), (int)$this->request->post("limit"));
        $get->setOrderBy(...$this->query->getOrderBy($map, "sort", "asc"));
        $raw = [];
        $data = $this->query->get($get, function (Builder $builder) use (&$raw, $map) {
            if (isset($map['user_id']) && $map['user_id'] > 0) {
                $builder = $builder->where("user_id", $map['user_id']);
            } else {
                $builder = $builder->whereNull("user_id");
            }

            $raw['item_count'] = (clone $builder)->count();
            $raw['not_sold_count'] = (clone $builder)->where("status", 0)->count();
            $raw['sold_count'] = (clone $builder)->where("status", 1)->count();

            return $builder
                ->withSum("order as order_amount", "amount")
                ->withSum("todayOrder as today_amount", "amount")
                ->withSum("yesterdayOrder as yesterday_amount", "amount")
                ->withSum("weekdayOrder as weekday_amount", "amount")
                ->withSum("monthOrder as month_amount", "amount")
                ->withSum("lastMonthOrder as last_month_amount", "amount")
                ->with(['sku' => function (HasMany $hasMany) {
                    $hasMany->orderBy("sort", "asc")->select(["id", "name", "item_id", "picture_thumb_url", "price", "private_display", "repertory_item_sku_id"]);
                }, 'category' => function (HasOne $one) {
                    $one->select(["id", "name", "icon"]);
                }, 'user' => function (HasOne $one) {
                    $one->select(['id', "username", "avatar"]);
                }, 'repertoryItem' => function (HasOne $one) {
                    $one->select(['id', "status"]);
                }
                ]);
        });

        foreach ($data['list'] as $index => $item) {
            foreach ($item['sku'] as $key => $sku) {
                try {
                    $data['list'][$index]["sku"][$key]['stock'] = $this->ship->stock($sku['repertory_item_sku_id']);
                } catch (\Throwable $e) {
                    $data['list'][$index]["sku"][$key]['stock'] = "异常";
                }
                unset($data['list'][$index]["sku"][$key]['repertory_item_sku_id']);
            }
        }

        return $this->json(data: array_merge($data, $raw));
    }

    /**
     * @return Response
     * @throws JSONException
     */
    #[Validator([
        [\App\Validator\Admin\Item::class, "name"],
        [Common::class, "id"]
    ])]
    public function save(): Response
    {
        $map = $this->request->post(flags: Filter::NORMAL);
        $save = new Save(Model::class);
        $save->disableAddable();
        $save->setMap($map);
        try {
            $this->query->save($save);

            $item = isset($map['id']) ? Model::with([
                "repertoryItem" => function (HasOne $one) {
                    $one->with(["sku" => function (HasMany $hasMany) {
                        $hasMany->with(["wholesale"]);
                    }]);
                }
            ])->find($map['id']) : null;

            $item && $this->item->syncRepertoryItem($item, $item->repertoryItem);
        } catch (\Exception $exception) {
            throw new JSONException("保存失败，错误：" . $exception->getMessage());
        }
        return $this->response->json(message: "保存成功");
    }


    /**
     * @return Response
     */
    public function del(): Response
    {
        $delete = new Delete(Model::class, (array)$this->request->post("list"));
        $this->query->delete($delete);
        return $this->response->json(message: "删除成功");
    }

    /**
     * 按百分比调控商品售价。正数上调，负数下调。只改售价，不动成本。
     */
    public function adjustPrice(): Response
    {
        try {
            $percent = (float)$this->request->post("percent");
            if ($percent == 0.0 || $percent <= -100) {
                return $this->json(0, "请输入有效百分比，例如 10 表示上调 10%，-5 表示下调 5%");
            }

            $scope = (string)$this->request->post("scope");
            $rawIds = $this->request->post("ids");
            if (is_string($rawIds)) {
                $rawIds = explode(",", $rawIds);
            }
            $ids = array_values(array_filter(array_map("intval", (array)$rawIds)));
            if ($scope === "selected" && count($ids) === 0) {
                return $this->json(0, "请先勾选要调控的商品");
            }

            $factor = 1 + ($percent / 100);
            $skuIds = \App\Model\ItemSku::query()
                ->when($scope === "selected", fn(Builder $q) => $q->whereIn("item_id", $ids))
                ->pluck("id")
                ->all();

            if (count($skuIds) === 0) {
                return $this->json(0, "没有可调控的商品");
            }

            $wholesaleIds = \App\Model\ItemSkuWholesale::query()->whereIn("sku_id", $skuIds)->pluck("id")->all();

            $updated = \Kernel\Database\Db::transaction(function () use ($factor, $skuIds, $wholesaleIds) {
                $count = \Kernel\Database\Db::table("item_sku")
                    ->whereIn("id", $skuIds)->where("price", ">", 0)
                    ->update(["price" => \Kernel\Database\Db::raw("ROUND(price * {$factor}, 2)")]);
                foreach (["item_sku_level", "item_sku_user", "item_sku_wholesale"] as $table) {
                    \Kernel\Database\Db::table($table)
                        ->whereIn("sku_id", $skuIds)->where("price", ">", 0)
                        ->update(["price" => \Kernel\Database\Db::raw("ROUND(price * {$factor}, 2)")]);
                }
                if (count($wholesaleIds) > 0) {
                    foreach (["item_sku_wholesale_level", "item_sku_wholesale_user"] as $table) {
                        \Kernel\Database\Db::table($table)
                            ->whereIn("wholesale_id", $wholesaleIds)->where("price", ">", 0)
                            ->update(["price" => \Kernel\Database\Db::raw("ROUND(price * {$factor}, 2)")]);
                    }
                }
                return $count;
            });

            $direction = $percent > 0 ? "上调" : "下调";

            $itemIds = \App\Model\ItemSku::query()->whereIn("id", $skuIds)->pluck("item_id")->unique()->all();
            foreach ($itemIds as $itemId) {
                $item = Model::query()->find($itemId);
                if (!$item) {
                    continue;
                }
                if ((int)$item->markup_mode === 0 && is_array($item->markup)) {
                    $markup = $item->markup;
                    $markup['sync_amount'] = 0;
                    $item->markup = $markup;
                    $item->save();
                } elseif ((int)$item->markup_mode === 1) {
                    $item->markup_mode = 0;
                    $item->markup = [
                        'sync_amount' => 0,
                        'sync_name' => 0,
                        'sync_introduce' => 0,
                        'sync_picture' => 0,
                        'sync_sku_name' => 0,
                        'sync_sku_picture' => 0,
                        'keep_decimals' => '2',
                        'drift_model' => 0,
                        'drift_value' => '0',
                        'drift_base_amount' => '10',
                    ];
                    $item->save();
                }
            }

            return $this->json(message: "已{$direction} " . abs($percent) . "%，共调整 {$updated} 个 SKU 售价，已关闭价格同步防止上架时被覆盖");
        } catch (\Throwable $e) {
            return $this->json(0, "调控失败：" . $e->getMessage());
        }
    }

    /**
     * 改前台显示销量。真实订单不变，只改额外销量。
     */
    public function adjustSold(): Response
    {
        $mode = (string)$this->request->post("mode");
        $mode = $mode === "1" ? "set" : ($mode === "2" ? "add" : $mode);
        $value = (int)$this->request->post("value");
        if (!in_array($mode, ["set", "add"], true)) {
            throw new JSONException("请选择设置方式");
        }
        if ($mode === "set" && $value < 0) {
            throw new JSONException("显示销量不能小于 0");
        }

        $scope = (string)$this->request->post("scope");
        $rawIds = $this->request->post("ids", Filter::NORMAL);
        if (is_string($rawIds)) {
            $rawIds = explode(",", $rawIds);
        }
        $ids = array_values(array_filter(array_map("intval", (array)$rawIds)));
        if ($scope === "selected" && count($ids) === 0) {
            throw new JSONException("请先勾选要修改的商品");
        }

        $items = Model::query()
            ->when($scope === "selected", fn(Builder $q) => $q->whereIn("id", $ids))
            ->get(["id", "repertory_item_id", "sold_offset"]);

        if ($items->isEmpty()) {
            throw new JSONException("没有可修改的商品");
        }

        $count = 0;
        foreach ($items as $item) {
            $real = (int)\App\Model\RepertoryOrder::query()
                ->where("repertory_item_id", $item->repertory_item_id)
                ->where("status", 1)
                ->sum("quantity");
            $offset = $mode === "set"
                ? $value - $real
                : (int)$item->sold_offset + $value;
            Model::query()->where("id", $item->id)->update(["sold_offset" => $offset]);
            $count++;
        }

        return $this->json(message: "已更新 {$count} 个商品的显示销量");
    }
}