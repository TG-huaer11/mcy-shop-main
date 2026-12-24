<?php
declare (strict_types=1);

namespace App\Controller\User\API\Report;

use App\Controller\User\Base;
use App\Entity\Query\Get;
use App\Entity\Report\Reply;
use App\Interceptor\PostDecrypt;
use App\Interceptor\User;
use App\Interceptor\Waf;
use App\Model\OrderReport as Model;
use App\Model\OrderReportMessage;
use App\Service\Common\Query;
use App\Service\User\OrderReport;
use App\Validator\Common;
use App\Validator\User\Report;
use Hyperf\Database\Model\Builder;
use Hyperf\Database\Model\Relations\HasOne;
use Kernel\Annotation\Inject;
use Kernel\Annotation\Interceptor;
use Kernel\Annotation\Validator;
use Kernel\Context\Interface\Response;
use Kernel\Exception\JSONException;
use Kernel\Exception\RuntimeException;
use Kernel\Waf\Filter;

#[Interceptor(class: [PostDecrypt::class, Waf::class, User::class], type: Interceptor::API)]
class Order extends Base
{
    #[Inject]
    private Query $query;

    #[Inject]
    private OrderReport $orderReport;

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
        $tradeNo = trim((string)($map['trade_no'] ?? ''));
        unset($map['trade_no']);
        $get = new Get(Model::class);
        $get->setWhere($map);
        $get->setPaginate((int)$this->request->post("page"), (int)$this->request->post("limit"));
        $get->setOrderBy("order_report.id", "desc");
        //只回买家维权所需字段，排除 supply_id/merchant_id/refund_merchant_amount 等内部字段
        $get->setColumn("order_report.id", "order_report.order_item_id", "order_report.customer_id", "order_report.status", "order_report.type", "order_report.expect", "order_report.handle_type", "order_report.refund_amount", "order_report.create_time");
        $data = $this->query->get($get, function (Builder $builder) use ($map) {
            $builder = $builder
                ->where("order_report.customer_id", $this->getUser()->id)
                ->with([
                    "orderItem" => function (HasOne $one) {
                        $one->with([
                            'item' => function (HasOne $one) {
                                $one->select(['id', 'name', 'picture_thumb_url']);
                            },
                            'sku' => function (HasOne $one) {
                                $one->with([
                                    'repertoryItemSku' => function (HasOne $one) {
                                        $one->select(['id', 'supply_price', 'cost', 'user_id', 'stock_price']);
                                    }
                                ])->select(['id', 'name', 'picture_thumb_url', 'repertory_item_sku_id']);
                            },
                            'order' => function (HasOne $one) {
                                $one->select(['id', 'trade_no']);
                            }
                        ]);
                    }
                ]);

            if ($tradeNo !== "") {
                $builder = $builder
                    ->leftJoin("order_item", "order_report.order_item_id", "=", "order_item.id")
                    ->leftJoin("order", "order_item.order_id", "=", "order.id")
                    ->where(function (Builder $query) use ($tradeNo) {
                        $query->where("order.trade_no", $tradeNo)
                            ->orWhere("order_item.trade_no", $tradeNo);
                    });
            }

            return $builder;

        });
        return $this->json(data: $data);
    }

    /**
     * @return Response
     * @throws RuntimeException
     */
    #[Validator([
        [\App\Validator\Admin\OrderReport::class, "reportId"]
    ])]
    public function message(): Response
    {
        $message = OrderReportMessage::query()
            ->where("order_report_message.order_report_id", $this->request->post("report_id", Filter::INTEGER))
            ->leftJoin("order_report", "order_report_message.order_report_id", "=", "order_report.id")
            ->where("order_report.customer_id", $this->getUser()->id)
            ->get(["order_report_message.*"]);
        return $this->json(data: $message->toArray());
    }

    /**
     * @return Response
     * @throws JSONException
     * @throws RuntimeException
     */
    #[Validator([
        [\App\Validator\Admin\OrderReport::class, ["reportId"]]
    ])]
    public function heartbeat(): Response
    {
        $reportId = $this->request->post("report_id", Filter::INTEGER);
        /**
         * @var Model $orderReport
         */
        $orderReport = Model::query()->find($reportId, ["id", "customer_id", "status", "handle_type"]);
        if ($orderReport?->customer_id != $this->getUser()->id) {
            throw new JSONException("订单不存在");
        }

        $message = OrderReportMessage::query()->where("order_report_id", $reportId)->orderBy("id", "desc")->first();
        return $this->json(data: ["latest" => $message?->id, "order" => $orderReport]);
    }

    /**
     * @return Response
     * @throws RuntimeException
     */
    #[Validator([
        [\App\Validator\Admin\OrderReport::class, ["reportId", "message"]]
    ])]
    public function reply(): Response
    {
        $imageUrl = $this->request->post("image_url");
        $reply = new Reply(
            userId: $this->getUser()->id,
            reportId: $this->request->post("report_id", Filter::INTEGER),
            message: $this->request->post("message")
        );

        $imageUrl && $reply->setImageUrl($imageUrl);

        $this->orderReport->reply($reply);

        return $this->json();
    }

    /**
     * @return Response
     * @throws RuntimeException
     */
    #[Validator([
        [Common::class, "id"],
        [Report::class, ["type", "expect", "message"]]
    ])]
    public function apply(): Response
    {
        $imageUrl = $this->request->post("image_url");
        $order = new \App\Entity\Report\Order(
            $this->request->post("id", Filter::INTEGER),
            $this->getUser()->id,
            $this->request->post("type", Filter::INTEGER),
            $this->request->post("expect", Filter::INTEGER),
            $this->request->post("message"),
        );
        $imageUrl && $order->setImageUrl($imageUrl);
        $this->orderReport->apply($order);
        return $this->json();
    }

    /**
     * 按订单号找到买家自己的订单，并告诉前端能不能申请售后。
     */
    public function lookup(): Response
    {
        $tradeNo = trim((string)$this->request->post("trade_no"));
        if ($tradeNo === "") {
            throw new JSONException("请输入订单号");
        }

        $item = \App\Model\OrderItem::query()
            ->leftJoin("order", "order_item.order_id", "=", "order.id")
            ->where("order.customer_id", $this->getUser()->id)
            ->where(function (Builder $query) use ($tradeNo) {
                $query->where("order.trade_no", $tradeNo)
                    ->orWhere("order_item.trade_no", $tradeNo);
            })
            ->select(["order_item.id", "order_item.status", "order.trade_no", "order.status as pay_status"])
            ->first();

        if (!$item) {
            throw new JSONException("没有找到这个订单");
        }

        $report = Model::query()
            ->where("order_item_id", $item->id)
            ->where("customer_id", $this->getUser()->id)
            ->first(["id", "status"]);

        return $this->json(data: [
            "id" => $item->id,
            "trade_no" => $item->trade_no,
            "status" => $item->status,
            "pay_status" => (int)$item->pay_status,
            "report_id" => $report?->id,
        ]);
    }
}