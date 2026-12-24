<?php
declare (strict_types=1);

namespace App\Service\User\Bind;

use App\Entity\Shop\CreateOrder;
use App\Entity\Shop\Product;
use App\Entity\Shop\Sku;
use App\Entity\Shop\Trade;
use App\Model\ItemSku;
use App\Model\ItemSkuLevel;
use App\Model\ItemSkuUser;
use App\Model\ItemSkuWholesale;
use App\Model\ItemSkuWholesaleLevel;
use App\Model\ItemSkuWholesaleUser;
use App\Model\OrderItem;
use App\Model\OrderRecharge;
use App\Model\RepertoryItem;
use App\Model\RepertoryItemSku;
use App\Model\User;
use App\Model\UserGroup;
use App\Model\UserLevel;
use App\Service\Common\RepertoryOrder;
use App\Service\Common\Ship;
use Hyperf\Database\Model\Collection;
use Hyperf\Database\Model\Relations\HasOne;
use Hyperf\Database\Model\Relations\Relation;
use Kernel\Annotation\Inject;
use Kernel\Container\Di;
use Kernel\Database\Db;
use Kernel\Exception\JSONException;
use Kernel\Exception\NotFoundException;
use Kernel\Exception\ServiceException;
use Kernel\Log\Log;
use Kernel\Plugin\Const\Point;
use Kernel\Plugin\Plugin;
use Kernel\Plugin\Usr;
use Kernel\Util\Date;
use Kernel\Util\Decimal;
use Kernel\Util\Str;
use Kernel\Util\UserAgent;
use Kernel\Waf\Firewall;

class Order implements \App\Service\User\Order
{

    #[Inject]
    private Ship $ship;

    #[Inject]
    private RepertoryOrder $repertoryOrder;

    #[Inject]
    private \App\Service\User\Pay $pay;

    #[Inject]
    private \App\Service\User\Bill $bill;

    #[Inject]
    private \App\Service\User\Balance $balance;

    #[Inject]
    private \App\Service\User\Lifetime $lifetime;

    #[Inject]
    private \App\Service\User\OpenMerchant $openMerchant;

    #[Inject]
    private \App\Service\User\Level $level;

    #[Inject]
    private \App\Service\Common\RepertoryItemSku $repertoryItemSku;

    /**
     * 创建主订单
     * @param CreateOrder $createOrder
     * @param callable|null $callable
     * @return mixed
     */
    public function create(CreateOrder $createOrder, ?callable $callable = null): mixed
    {
        $order = new \App\Model\Order();
        $order->trade_no = Str::generateTradeNo();
        $order->client_id = $createOrder->clientId;
        $order->create_ip = $createOrder->clientIp;
        $order->create_device = UserAgent::getDevice($createOrder->userAgent);
        $order->create_browser = UserAgent::getBrowser($createOrder->userAgent);
        $order->status = 0;
        $order->type = $createOrder->type;
        $order->create_time = Date::current();
        $order->total_amount = $createOrder->amount;
        $createOrder->customer && ($order->customer_id = $createOrder->customer->id);
        $createOrder->merchant && ($order->user_id = $createOrder->merchant->id);
        $createOrder->invite && ($order->invite_id = $createOrder->invite->id);
        $createOrder->option && ($order->option = json_encode($createOrder->option));

        $order->save();

        if ($callable) {
            return call_user_func_array($callable, [&$order]);
        }

        return $order;
    }

    /**
     * @param array $items
     * @param string $clientId
     * @param string $createIp
     * @param string $createUa
     * @param User|null $customer
     * @param User|null $user
     * @param User|null $invite
     * @return Trade
     * @throws JSONException
     * @throws \Throwable
     */
    public function trade(array $items, string $clientId, string $createIp, string $createUa, ?User $customer = null, ?User $user = null, ?User $invite = null): Trade
    {
        /**
         * @var \App\Service\User\Item $itemService
         */
        $itemService = Di::inst()->make(\App\Service\User\Item::class);

        if (count($items) == 0) {
            throw new JSONException("您还没有选择商品");
        }

        if (count($items) > 100) {
            throw new JSONException("单次下单商品种类过多");
        }

        $skuQtyMap = [];
        foreach ($items as $cart) {
            $sid = (int)($cart['sku_id'] ?? 0);
            $sid > 0 && ($skuQtyMap[$sid] = ($skuQtyMap[$sid] ?? 0) + (int)($cart['quantity'] ?? 0));
        }

        if ($exists = \App\Model\Order::query()->where("status", 0)->where("create_time", ">", \date("Y-m-d H:i:s", time() - 360))->where("client_id", $clientId)->first()) {
            throw new JSONException($exists->trade_no, 9);
        }

        Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($user?->id), Point::SERVICE_ORDER_TRADE_BEFORE, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $items, $customer, $user, $invite);
        return Db::transaction(function () use ($createIp, $createUa, $clientId, $items, $customer, $user, $invite, $itemService, $skuQtyMap) {
            $createOrder = new CreateOrder(\App\Const\Order::ORDER_TYPE_PRODUCT, $clientId, $createUa, $createIp);
            $createOrder->setMerchant($user);
            $createOrder->setCustomer($customer);
            $createOrder->setInvite($invite);
            $order = $this->create($createOrder, function (\App\Model\Order $order) use ($invite, $user, $customer, $items, $itemService, $clientId, $skuQtyMap) {
                foreach ($items as $cart) {

                    $skuId = (int)$cart['sku_id'];
                    $quantity = (int)$cart['quantity'];
                    $widget = [];

                    if ($skuId <= 0) {
                        throw new JSONException("SKU错误");
                    }

                    if (!preg_match("/^(?!0)\d{1,11}$/", (string)$quantity)) {
                        throw new JSONException("购买数量必须大于0，且不能超过11位");
                    }

                    /**
                     * @var ItemSku $itemSku
                     */
                    $itemSku = ItemSku::with(["repertoryItemSku", "item" => function (Relation $relation) {
                        $relation->with(["repertoryItem"]);
                    }])->find($skuId);

                    if (!$itemSku) {
                        throw new JSONException("SKU不存在");
                    }

                    /**
                     * @var \App\Model\Item $item
                     */
                    $item = $itemSku->item;

                    if (!$item || (int)$item->user_id !== (int)$user?->id) {
                        throw new JSONException("SKU不存在");
                    }

                    if ($item->status != 1) {
                        throw new JSONException(sprintf("[%s]商品还未上架", $item->name));
                    }

                    /**
                     * @var RepertoryItem $repertoryItem
                     */
                    $repertoryItem = $item->repertoryItem;

                    if ($repertoryItem->status != 2) {
                        throw new JSONException(sprintf("[%s]商品源暂不可用", $item->name));
                    }

                    Plugin::instance()->unsafeMultiHook([$user?->id, $repertoryItem?->user_id], Point::SERVICE_ORDER_TRADE_CREATE_ITEM_BEFORE, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $cart, $order, $customer, $user, $invite);

                    $skuTotalQty = $skuQtyMap[$skuId] ?? $quantity;
                    $quantityRestriction = $itemService->getQuantityRestriction($user?->id, $itemSku->repertoryItemSku);
                    if ($quantityRestriction->min > $quantity) {
                        throw new JSONException(sprintf("[%s]购买数量不能低于 %d 件", $item->name, $quantityRestriction->min));
                    }

                    if ($quantityRestriction->max != 0 && $quantityRestriction->max < $skuTotalQty) {
                        throw new JSONException(sprintf("[%s]购买数量不能大于 %d 件", $item->name, $quantityRestriction->max));
                    }

                    if ($quantityRestriction->total != 0) {
                        $totalPurchases = OrderItem::query()
                            ->leftJoin("order", "order_item.order_id", "=", "order.id")
                            ->where("order_item.sku_id", $skuId)
                            ->where("order.status", 1);

                        if ($customer) {
                            $totalPurchases = $totalPurchases->where("order.customer_id", $customer->id);
                        } else {
                            $totalPurchases = $totalPurchases->where("order.client_id", $clientId);
                        }

                        $totalPurchases = $totalPurchases->sum("quantity");

                        if (($totalPurchases + $skuTotalQty) > $quantityRestriction->total) {
                            throw new JSONException(sprintf("[%s]该商品最多购买 %d 件，您暂时已经无法进行购买", $item->name, $quantityRestriction->total));
                        }
                    }

                    $this->repertoryItemSku->delCache((int)$itemSku->repertoryItemSku->id, true);
                    if (!$this->ship->hasEnoughStock((int)$itemSku->repertoryItemSku->id, $quantity)) {
                        throw new JSONException(sprintf("[%s(%s)]商品库存不足", $repertoryItem->name, $itemSku->name));
                    }

                    $widgets = (array)json_decode((string)$repertoryItem->widget, true) ?: [];

                    foreach ($widgets as $wid) {
                        if (!empty($wid['regex'])) {
                            if (!isset($cart[$wid['name']]) || $cart[$wid['name']] === "") {
                                throw new JSONException(sprintf("%s 不能为空", $wid['title']));
                            }
                            if (!Str::safeRegexMatch((string)$wid['regex'], (string)$cart[$wid['name']])) {
                                throw new JSONException((string)$wid['error']);
                            }
                        }
                        $widget[$wid['name']] = [
                            "title" => $wid['title'],
                            'value' => $cart[$wid['name']] ?? ""
                        ];
                    }

                    if (!$this->ship->inspection((int)$itemSku->repertoryItemSku->id, $cart)) {
                        throw new ServiceException("此商品暂时无法购买，请稍后再试");
                    }

                    $amount = $this->getAmount($customer, $itemSku, $quantity);
                    $dividendAmount = $this->getDividendAmount($invite, $itemSku, $quantity);

                    $totalAmount = (new Decimal($amount, 6))->mul((string)$quantity)->getAmount(2);

                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->item_id = $item->id;
                    $orderItem->sku_id = $itemSku->id;
                    $orderItem->quantity = $quantity;
                    $orderItem->amount = $totalAmount;
                    $invite && ($orderItem->dividend_amount = $dividendAmount);
                    $orderItem->status = 0;
                    $orderItem->widget = $widget;
                    $orderItem->create_time = $order->create_time;
                    $orderItem->trade_no = Str::generateTradeNo();
                    $user && ($orderItem->user_id = $user->id);

                    Plugin::instance()->unsafeMultiHook([$user?->id, $repertoryItem?->user_id], Point::SERVICE_ORDER_TRADE_CREATE_ITEM_READY, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $cart, $order, $orderItem, $customer, $user, $invite);
                    $orderItem->save();
                    Plugin::instance()->unsafeMultiHook([$user?->id, $repertoryItem?->user_id], Point::SERVICE_ORDER_TRADE_CREATE_ITEM_FINISH, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $cart, $order, $orderItem, $customer, $user, $invite);
                    $order->total_amount = (new Decimal((string)$order->total_amount, 2))->add($orderItem->amount)->getAmount();
                }
                $order->save();

                Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($user?->id), Point::SERVICE_ORDER_TRADE_CREATE_ORDER, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $order, $items, $customer, $user, $invite);
                return $order;
            });
            $trade = new Trade(
                $order->trade_no,
                (string)$order->total_amount,
                $order->create_time
            );
            Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($user?->id), Point::SERVICE_ORDER_TRADE_AFTER, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $trade, $items, $customer, $user, $invite);
            return $trade;
        }, \Kernel\Database\Const\Db::ISOLATION_SERIALIZABLE);
    }

    /**
     * @param string $amount
     * @param string $clientId
     * @param string $createIp
     * @param string $createUa
     * @param User|null $customer
     * @return Trade
     * @throws \Throwable
     */
    public function recharge(string $amount, string $clientId, string $createIp, string $createUa, ?User $customer = null): Trade
    {
        return Db::transaction(function () use ($amount, $customer, $createIp, $createUa, $clientId) {
            $createOrder = new CreateOrder(\App\Const\Order::ORDER_TYPE_RECHARGE, $clientId, $createUa, $createIp);

            if ($customer->pid > 0) {
                $createOrder->setMerchant(User::query()->find($customer->pid));
            }

            $createOrder->setCustomer($customer);
            $createOrder->setAmount($amount);
            $createOrder->setProductInfo("/assets/common/images/wallet.png", "余额");

            $order = $this->create($createOrder, function (\App\Model\Order $order) use ($customer, $amount) {
                $orderRecharge = new OrderRecharge();
                $customer->pid > 0 && ($orderRecharge->user_id = $customer->pid);
                $orderRecharge->order_id = $order->id;
                $orderRecharge->trade_no = Str::generateTradeNo();
                $orderRecharge->amount = $amount;
                $orderRecharge->status = 0;
                $orderRecharge->create_time = $order->create_time;
                $orderRecharge->save();
                return $order;
            });

            return new Trade(
                $order->trade_no,
                (string)$order->total_amount,
                $order->create_time
            );
        }, \Kernel\Database\Const\Db::ISOLATION_SERIALIZABLE);
    }

    /**
     * @param string $tradeNo
     * @return bool
     * @throws \Exception
     */
    public function cancel(string $tradeNo, ?User $customer, string $clientId): bool
    {
        $order = \App\Model\Order::query()->where("trade_no", $tradeNo)->first();
        if (!$order) {
            return false;
        }
        if ($order->status != 0) {
            return false;
        }

        $ownByUser = $customer && (int)$order->customer_id === (int)$customer->id;
        $ownByClient = !empty($order->client_id) && $clientId !== "" && (string)$order->client_id === $clientId;
        if (!$ownByUser && !$ownByClient) {
            return false;
        }

        $order->delete();
        return true;
    }

    /**
     * @param User|null $customer
     * @param ItemSku $itemSku
     * @param int $quantity
     * @return string
     */
    public function getAmount(?User $customer, ItemSku $itemSku, int $quantity = 1): string
    {
        $prices[] = $itemSku->price;

        /**
         * @var UserLevel $level
         */
        $level = $customer?->level ?? null;

        /**
         * @var ItemSkuWholesale $itemSkuWholesale
         */
        $itemSkuWholesale = ItemSkuWholesale::query()->where("sku_id", $itemSku->id)->where("quantity", "<=", $quantity)->orderBy("quantity", "desc")->first();
        if ($itemSkuWholesale) {
            $prices[] = $itemSkuWholesale->price;
            if ($customer) {
                if ($level) {
                    /**
                     * @var ItemSkuWholesaleLevel $itemSkuWholesaleLevel
                     */
                    $itemSkuWholesaleLevel = ItemSkuWholesaleLevel::query()->where("wholesale_id", $itemSkuWholesale->id)->where("level_id", $level->id)->where("status", 1)->first();
                    if ($itemSkuWholesaleLevel) {
                        $prices[] = $itemSkuWholesaleLevel->price;
                    }
                }

                /**
                 * @var ItemSkuWholesaleUser $itemSkuWholesaleUser
                 */
                $itemSkuWholesaleUser = ItemSkuWholesaleUser::query()->where("customer_id", $customer->id)->where("wholesale_id", $itemSkuWholesale->id)->where("status", 1)->first();
                if ($itemSkuWholesaleUser) {
                    $prices[] = $itemSkuWholesaleUser->price;
                }
            }
        }

        if ($customer) {
            /**
             * @var ItemSkuLevel $itemSkuLevel
             */
            if ($level) {
                $itemSkuLevel = ItemSkuLevel::query()->where("level_id", $level->id)->where("sku_id", $itemSku->id)->where("status", 1)->first();
                if ($itemSkuLevel) {
                    $prices[] = $itemSkuLevel->price;
                }
            }
            // ===== 全局会员等级百分比折扣（后台 level_discount）=====
            if ($level) {
                $levelDiscountMap = [];
                $enable = true;
                try {
                    $cfg = \App\Model\Config::main('level_discount');
                    if (is_array($cfg) && $cfg) {
                        if (isset($cfg['enable']) && (string)$cfg['enable'] === '0') {
                            $enable = false;
                        }
                        foreach ($cfg as $k => $v) {
                            if ($k === 'enable') {
                                continue;
                            }
                            if (is_numeric($k) && is_numeric($v) && (float)$v > 0 && (float)$v <= 1) {
                                $levelDiscountMap[(int)$k] = (string)$v;
                            }
                        }
                    }
                } catch (\Throwable $e) {
                }

                if ($enable) {
                    $rate = $levelDiscountMap[(int)$level->id] ?? null;
                    if ($rate !== null && is_numeric($rate) && (float)$rate > 0 && (float)$rate < 1) {
                        $prices[] = (new Decimal((string)$itemSku->price, 6))
                            ->mul((string)$rate)
                            ->getAmount(2);
                    }
                }
            }
            // ===== 全局会员等级百分比折扣 END =====
            /**
             * @var ItemSkuUser $itemSkuUser
             */
            $itemSkuUser = ItemSkuUser::query()->where("customer_id", $customer->id)->where("sku_id", $itemSku->id)->where("status", 1)->first();
            if ($itemSkuUser) {
                $prices[] = $itemSkuUser->price;
            }
        }

        $prices = array_filter($prices, fn($p) => is_numeric($p) && (float)$p >= 0);
        if (empty($prices)) {
            return (string)$itemSku->price;
        }
        sort($prices);
        return (string)array_shift($prices);
    }

    /**
     * @param User|null $invite
     * @param ItemSku $itemSku
     * @param int $quantity
     * @return string
     */
    public function getDividendAmount(?User $invite, ItemSku $itemSku, int $quantity = 1): string
    {
        $prices[] = $itemSku->dividend_amount ?? "0";

        /**
         * @var UserLevel $level
         */
        $level = $invite->level ?? null;

        if (!$invite) {
            return "0";
        }

        /**
         * @var ItemSkuWholesale $itemSkuWholesale
         */
        $itemSkuWholesale = ItemSkuWholesale::query()->where("sku_id", $itemSku->id)->where("quantity", "<=", $quantity)->orderBy("quantity", "desc")->first();
        if ($itemSkuWholesale) {
            $prices[] = $itemSkuWholesale->dividend_amount;

            if ($level) {
                /**
                 * @var ItemSkuWholesaleLevel $itemSkuWholesaleLevel
                 */
                $itemSkuWholesaleLevel = ItemSkuWholesaleLevel::query()->where("wholesale_id", $itemSkuWholesale->id)->where("level_id", $level->id)->where("status", 1)->first();
                if ($itemSkuWholesaleLevel) {
                    $prices[] = $itemSkuWholesaleLevel->dividend_amount;
                }
            }

            /**
             * @var ItemSkuWholesaleUser $itemSkuWholesaleUser
             */
            $itemSkuWholesaleUser = ItemSkuWholesaleUser::query()->where("customer_id", $invite->id)->where("wholesale_id", $itemSkuWholesale->id)->where("status", 1)->first();
            if ($itemSkuWholesaleUser) {
                $prices[] = $itemSkuWholesaleUser->dividend_amount;
            }
        }

        /**
         * @var ItemSkuLevel $itemSkuLevel
         */
        if ($level) {
            $itemSkuLevel = ItemSkuLevel::query()->where("level_id", $level->id)->where("sku_id", $itemSku->id)->where("status", 1)->first();
            if ($itemSkuLevel) {
                $prices[] = $itemSkuLevel->dividend_amount;
            }
        }

        /**
         * @var ItemSkuUser $itemSkuUser
         */
        $itemSkuUser = ItemSkuUser::query()->where("customer_id", $invite->id)->where("sku_id", $itemSku->id)->where("status", 1)->first();
        if ($itemSkuUser) {
            $prices[] = $itemSkuUser->dividend_amount;
        }

        $prices = array_filter($prices, fn($p) => is_numeric($p) && (float)$p >= 0);
        if (empty($prices)) {
            return "0";
        }
        sort($prices);
        return (string)array_shift($prices);
    }

    /**
     * @param User|null $customer
     * @param User|null $merchant
     * @param \App\Model\PayOrder $payOrder
     * @param \App\Model\Order $order
     * @param array $option
     * @return void
     */
    private function orderPaid(?User $customer, ?User $merchant, \App\Model\PayOrder $payOrder, \App\Model\Order $order, array $option): void
    {
        if (in_array($order->type,
            [
                \App\Const\Order::ORDER_TYPE_PRODUCT,
                \App\Const\Order::ORDER_TYPE_UPGRADE_GROUP,
                \App\Const\Order::ORDER_TYPE_UPGRADE_LEVEL
            ]
        )) {
            $customer && $this->lifetime->increment($customer->id, "total_consumption_amount", (string)$order->total_amount);
        }

        if ($order->type == \App\Const\Order::ORDER_TYPE_RECHARGE) {
            $customer && $this->lifetime->increment($customer->id, "total_recharge_amount", (string)$order->total_amount);
        }
    }

    /**
     * @param \App\Model\Order $order
     * @param string $clientIp
     * @return void
     * @throws JSONException
     * @throws \ReflectionException
     * @throws NotFoundException
     */
    public function deliver(\App\Model\Order $order, string $clientIp): void
    {
        if ($order->status != 3) {
            throw new JSONException("该商品无法使用该操作");
        }

        $now = Date::current();

        /**
         * @var \App\Model\PayOrder $payOrder
         */
        $payOrder = Di::inst()->make(\App\Service\User\PayOrder::class)->findPayOrder($order->id);
        $payOwner = $this->pay->findPayOwner($payOrder->pay_id);

        if ($order->type != \App\Const\Order::ORDER_TYPE_PRODUCT && $order->type != \App\Const\Order::ORDER_TYPE_UPGRADE_LEVEL && $payOwner !== \App\Service\User\Pay::OWNER_OFFICIAL && $payOwner !== null) {
            throw new JSONException("该业务无法使用自定义支付接口");
        }

        if ($payOrder->trade_amount > 0 && $payOrder->balance_amount > 0) {
            try {
                $this->balance->deduct($payOrder->customer_id, (string)$payOrder->balance_amount, \App\Const\Balance::TYPE_SHOPPING, $order->trade_no);
            } catch (\Throwable $e) {
                $this->balance->add(
                    userId: $payOrder->customer_id,
                    amount: (string)$payOrder->trade_amount,
                    type: \App\Const\Balance::TYPE_ORDER_REFUND,
                    isWithdraw: false,
                    tradeNo: $order->trade_no
                );
                $order->pay_time = $now;
                $order->status = 1;
                $order->save();
                return;
            }
        }

        $option = (array)json_decode((string)$order->option, true);

        switch ($order->type) {
            case \App\Const\Order::ORDER_TYPE_PRODUCT:
                $claimed = \App\Model\Order::query()->where("id", $order->id)->where("status", 3)->update([
                    "status" => 1,
                    "pay_time" => $now,
                ]);
                if ((int)$claimed !== 1) {
                    return;
                }
                $order->status = 1;

                $items = OrderItem::with(["sku", "item" => function (HasOne $hasOne) {
                    $hasOne->with("repertoryItem");
                }])->where("order_id", $order->id)->get();

                if ($payOwner === \App\Service\User\Pay::OWNER_MERCHANT && $payOrder->trade_amount > 0) {
                    $this->balance->deduct($order->user_id, $payOrder->trade_amount, \App\Const\Balance::TYPE_DEPOSIT, $order->trade_no);
                    Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($order->user_id), Point::SERVICE_ORDER_DELIVER_PRODUCT_PAY_OWNER_MERCHANT, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $order, $payOrder);
                }

                /**
                 * @var OrderItem $item
                 */
                foreach ($items as $item) {
                    /**
                     * @var ItemSku $sku
                     */
                    $sku = $item->sku;
                    try {
                        /**
                         * @var RepertoryItem $repertoryItem
                         */
                        $repertoryItem = $item->item->repertoryItem;
                        $balanceStatus = $repertoryItem->refund_mode == \App\Const\RepertoryItem::REFUND_MODE_UNCONDITIONALLY ? ($repertoryItem->auto_receipt_time == 0 ? \App\Const\Balance::STATUS_DIRECT : \App\Const\Balance::STATUS_DELAYED) : \App\Const\Balance::STATUS_DIRECT;
                        $balanceFreeze = (int)$repertoryItem->auto_receipt_time * 60;
                        $stockAmount = $this->repertoryOrder->getAmount($order->user, $sku->repertoryItemSku, $item->quantity);
                        $itemAmount = $item->amount;

                        if ($order->user_id > 0) {
                            if ($balanceStatus === \App\Const\Balance::STATUS_DELAYED) {
                                $this->balance->add(
                                    userId: $order->user_id,
                                    amount: $stockAmount,
                                    type: \App\Const\Balance::TYPE_APPROPRIATION,
                                    isWithdraw: false,
                                    tradeNo: $item->trade_no
                                );
                                $itemAmount = (new Decimal($item->amount))->sub($stockAmount)->getAmount();
                            }

                            $settlementAmount = (new Decimal($itemAmount))->sub((string)$item->dividend_amount)->getAmount();
                            if ($settlementAmount > 0) {
                                $this->balance->add(
                                    userId: $order->user_id,
                                    amount: $settlementAmount,
                                    type: \App\Const\Balance::TYPE_GOODS_SALE,
                                    isWithdraw: true,
                                    status: $balanceStatus,
                                    freeze: $balanceFreeze,
                                    tradeNo: $item->trade_no
                                );
                            } elseif ($settlementAmount < 0) {
                                $this->balance->deduct($order->user_id, -$settlementAmount, \App\Const\Balance::TYPE_GOODS_SALE, $item->trade_no);
                            }
                        }

                        $item->auto_receipt_time = \date("Y-m-d H:i:s", time() + ($repertoryItem->auto_receipt_time * 60));
                        $item->refund_mode = $repertoryItem->refund_mode;
                        $widget = [];
                        foreach ($item->widget as $name => $w) {
                            $widget[$name] = $w['value'];
                        }

                        try {
                            $trade = new \App\Entity\Repertory\Trade($order->user_id, $sku->repertory_item_sku_id, $item->quantity);
                            $trade->setMainTradeNo($order->trade_no);
                            $trade->setTradeNo($item->trade_no);
                            $trade->setWidget($widget);
                            $trade->setAmount((string)$item->amount);
                            $deliver = $this->repertoryOrder->trade($trade, $clientIp);
                            $contents = (string)($deliver->contents ?? '');
                            [$itemStatus, $treasure] = $this->classifyDeliver($contents, (int)$deliver->status, (int)$repertoryItem->auto_receipt_time);
                            if ($itemStatus === 6) {
                                Log::inst()->error("发货失败(已脱敏)：订单={$item->trade_no} 原文={$contents}");
                            }
                            $item->treasure = $treasure;
                            $item->status = $itemStatus;
                        } catch (\Throwable $e) {
                            Log::inst()->error("发货失败：订单={$item->trade_no} " . $e->getMessage());
                            $item->treasure = "发货处理中遇到问题，请联系客服处理";
                            $item->status = 6;
                        }

                        $this->dividend($order, $item, $balanceStatus, $balanceFreeze);

                        Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($order->user_id), Point::SERVICE_ORDER_DELIVER_PRODUCT_SUCCESS, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $item, $order);
                    } catch (\Throwable $e) {
                        Log::inst()->debug("出现错误：{$e->getMessage()}");
                        $item->status = 2;
                        Plugin::instance()->unsafeHook(Usr::inst()->userToEnv($order->user_id), Point::SERVICE_ORDER_DELIVER_PRODUCT_ERROR, \Kernel\Plugin\Const\Plugin::HOOK_TYPE_PAGE, $item, $order);
                    }

                    $item->update_time = $now;
                    $item->save();
                }
                break;
            case \App\Const\Order::ORDER_TYPE_RECHARGE:
                /**
                 * @var OrderRecharge $orderRecharge
                 */
                $orderRecharge = OrderRecharge::query()->where("order_id", $order->id)->first();
                $orderRecharge->status = 1;
                $orderRecharge->recharge_time = $now;
                $orderRecharge->save();
                $this->balance->add(
                    userId: $order->customer_id,
                    amount: (string)$orderRecharge->amount,
                    type: \App\Const\Balance::TYPE_RECHARGE,
                    isWithdraw: false,
                    tradeNo: $order->trade_no
                );
                break;
            case \App\Const\Order::ORDER_TYPE_UPGRADE_GROUP:
                isset($option['group_id']) && $this->openMerchant->become($order->customer_id, (int)$option['group_id'], true, $order->trade_no);
                break;
            case \App\Const\Order::ORDER_TYPE_UPGRADE_LEVEL:
                if (isset($option['level_id'])) {
                    $levelId = (int)$option['level_id'];
                    $level = UserLevel::find($levelId);
                    if ($level) {
                        /**
                         * @var User $merchant
                         */
                        $merchant = $level?->user;
                        /**
                         * @var UserGroup $group
                         */
                        $group = $merchant?->group;

                        if ($merchant && $group) {
                            $taxRatio = $group->tax_ratio > 0 ? (new Decimal($order->total_amount))->mul($group->tax_ratio)->getAmount() : 0;
                            if ($payOwner === \App\Service\User\Pay::OWNER_MERCHANT) {
                                $taxRatio > 0 && $this->balance->deduct($merchant->id, $taxRatio, \App\Const\Balance::TYPE_ORDER_DIVIDEND, $order->trade_no);
                            } else if ($payOwner === \App\Service\User\Pay::OWNER_OFFICIAL || ($payOwner === \App\Service\User\Pay::OWNER_MERCHANT && $payOrder->trade_amount <= 0)) {
                                $settlementAmount = (new Decimal($order->total_amount))->sub($taxRatio)->getAmount();
                                if ($settlementAmount > 0) {
                                    $this->balance->add(
                                        userId: $merchant->id,
                                        amount: $settlementAmount,
                                        type: \App\Const\Balance::TYPE_ORDER_DIVIDEND,
                                        isWithdraw: true,
                                        tradeNo: $order->trade_no
                                    );
                                }
                            }
                        }
                        $this->level->upgrade($order->customer_id, $levelId);
                    }
                }
                break;
            case \App\Const\Order::ORDER_TYPE_PLUGIN:
                break;
            default:
                throw new JSONException("订单类型错误");
        }

        $order->pay_time = $now;
        $order->status = 1;
        $order->save();

        $this->orderPaid($order->customer, $order->user, $payOrder, $order, $option);
    }

    /**
     * @param string $contents
     * @return bool
     */
    private function isShipFailure(string $contents): bool
    {
        if ($contents === '') {
            return false;
        }
        foreach (['cURL error', 'timed out', 'Operation timed out', '连接失败', '发货失败', '请直接申请售后', '库存不足', '发货插件未启用', 'UNCERTAIN:'] as $needle) {
            if (stripos($contents, $needle) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * 上游已出货一律当成功；只有明确业务失败才记平台发货失败；超时未确认保持等待发货。
     * @return array{0:int,1:string}
     */
    private function classifyDeliver(string $contents, int $deliverStatus, int $autoReceiptTime): array
    {
        if ($deliverStatus === 1 && !$this->isShipFailure($contents)) {
            return [$autoReceiptTime === 0 ? 3 : 1, $contents];
        }
        if ($this->isShipFailure($contents)) {
            return [6, "发货处理中遇到问题，请联系客服处理"];
        }
        $text = $contents !== '' ? $contents : "上游已接单，正在发货，请稍后刷新订单";
        return [0, $text];
    }

    /**
     * @param string $tradeNo
     * @param string|null $treasure
     * @param int $status
     * @return void
     * @throws \ReflectionException
     */
    public function syncDeliver(string $tradeNo, ?string $treasure, int $status): void
    {
        /**
         * @var OrderItem $orderItem
         */
        $orderItem = OrderItem::query()->where("trade_no", $tradeNo)->first();
        if (!$orderItem) {
            return;
        }
        $incomingFail = $treasure !== null && $treasure !== '' && $this->isShipFailure($treasure);
        if ($incomingFail) {
            return;
        }
        $shipped = in_array((int)$orderItem->status, [1, 3], true);
        if (!$shipped && $status === 1 && in_array((int)$orderItem->status, [0, 2, 6], true)) {
            $orderItem->status = 1;
        }
        if ($treasure) {
            $orderItem->treasure = Firewall::inst()->xssKiller($treasure);
        }
        $orderItem->save();
    }

    /**
     * @param int $orderItemId
     * @return void
     * @throws \Throwable
     */
    public function itemRestock(int $orderItemId): void
    {
        Db::transaction(function () use ($orderItemId) {
            /**
             * @var OrderItem $orderItem
             */
            $orderItem = OrderItem::with(['order'])->find($orderItemId);
            /**
             * @var \App\Model\Order $order
             */
            $order = $orderItem->order;

            /**
             * @var ItemSku $sku
             */
            $sku = $orderItem->sku;

            /**
             * @var RepertoryItem $repertoryItem
             */
            $repertoryItem = $orderItem?->item?->repertoryItem;

            if (!$orderItem || !$order || !$sku || !$repertoryItem) {
                throw new JSONException("订单不存在");
            }

            if ((int)$orderItem->status === 6 || ((int)$orderItem->status === 0 && str_contains((string)$orderItem->treasure, '上游'))) {
                // 平台发货失败，或上游结果还没确认
            } else {
                throw new JSONException("订单状态错误");
            }

            $widget = [];
            foreach ($orderItem->widget as $name => $w) {
                $widget[$name] = $w['value'];
            }

            $trade = new \App\Entity\Repertory\Trade($order->user_id, $sku->repertory_item_sku_id, $orderItem->quantity);
            $trade->setMainTradeNo($order->trade_no);
            $trade->setTradeNo($orderItem->trade_no);
            $trade->setWidget($widget);
            $trade->setAmount($orderItem->amount);
            $deliver = $this->repertoryOrder->trade($trade, $order->create_ip);

            $contents = (string)($deliver->contents ?? '');
            [$itemStatus, $treasure] = $this->classifyDeliver($contents, (int)$deliver->status, (int)$repertoryItem->auto_receipt_time);
            if ($itemStatus === 6) {
                Log::inst()->error("补单发货失败(已脱敏)：订单={$orderItem->trade_no} 原文={$contents}");
            }
            $orderItem->treasure = $treasure;
            $orderItem->status = $itemStatus;
            $orderItem->update_time = Date::current();
            $orderItem->save();
        }, \Kernel\Database\Const\Db::ISOLATION_SERIALIZABLE);
    }

    /**
     * @param int $repertoryItemId
     * @return int
     */
    public function getItemSold(int $repertoryItemId): int
    {
        return (int)\App\Model\RepertoryOrder::query()->where("repertory_item_id", $repertoryItemId)->where("status", 1)->sum("quantity");
    }

    /**
     * @throws JSONException
     */
    public function getCheckoutOrder(string $tradeNo): \App\Entity\Shop\Order
    {
        /**
         * @var \App\Model\Order $order
         */
        $order = \App\Model\Order::query()->where("trade_no", $tradeNo)->first();
        if (!$order) {
            throw new JSONException("订单不存在");
        }

        $orderEntity = new \App\Entity\Shop\Order($order);
        $items = [];

        if ($order->type == \App\Const\Order::ORDER_TYPE_PRODUCT) {
            $orderItems = OrderItem::with(['item', 'sku'])->where("order_id", $order->id)->get();
            /**
             * @var OrderItem $orderItem
             */
            foreach ($orderItems as $orderItem) {
                $orderItemEntity = new \App\Entity\Shop\OrderItem($orderItem);
                $orderItemEntity->setItem(new \App\Entity\Shop\Item($orderItem->item));
                $orderItemEntity->setSku(new Sku($orderItem->sku));
                $items[] = $orderItemEntity;
            }
        }

        /**
         * @var \App\Model\PayOrder $payOrder
         */
        $payOrder = \App\Model\PayOrder::query()->where("order_id", $order->id)->first();
        $payOrder && $orderEntity->setPayOrder(new \App\Entity\Pay\Order($payOrder));

        $option = json_decode((string)$order->option, true);
        if (isset($option['product'])) {
            $product = $option['product'];
            $orderEntity->setProduct(new Product($product['icon'] ?? "", $product['name'] ?? "", $product['quantity'] ?? 1));
        }

        $orderEntity->setItems($items);
        return $orderEntity;
    }

    /**
     * @param User|null $customer
     * @param string $clientId
     * @param string|null $tradeNo
     * @return \App\Entity\Shop\Order|null
     */
    public function getOrder(?User $customer, string $clientId, ?string $tradeNo): ?\App\Entity\Shop\Order
    {
        $order = \App\Model\Order::with(['item'])->where("type", 0);

        if ($tradeNo) {
            $order = $order->where("trade_no", $tradeNo);
            if ($customer) {
                $order = $order->where("customer_id", $customer->id);
            } else {
                $order = $order->where("client_id", $clientId);
            }
            $order = $order->first();
        } elseif ($customer) {
            $order = $order->where("customer_id", $customer->id)->orderBy("id", "desc")->first();
        } else {
            $order = $order->where("client_id", $clientId)->orderBy("id", "desc")->first();
        }

        if (!$order) {
            return null;
        }

        $payOrder = \App\Model\PayOrder::with(['pay'])->where("order_id", $order->id)->first();

        $orderEntity = new \App\Entity\Shop\Order($order);
        $items = [];
        /**
         * @var OrderItem $item
         */
        foreach ($order->item as $item) {
            $orderItem = new \App\Entity\Shop\OrderItem($item);
            $item->sku && $orderItem->setSku(new Sku($item->sku));
            $item->item && $orderItem->setItem(new \App\Entity\Shop\Item($item->item));
            if (in_array($item->status, [1, 3, 4])) {
                $ship = $this->getOrderItemShip($item);
                if ($ship) {
                    $orderItem->setRender($ship->isCustomRender());
                }
            }
            $items[] = $orderItem;
        }

        $orderEntity->setItems($items);

        if ($payOrder) {
            $payOrderEntity = new \App\Entity\Pay\Order($payOrder);
            if ($payOrder->pay) {
                $payOrderEntity->setPay(new \App\Entity\Pay\Pay($payOrder->pay));
            }
            $orderEntity->setPayOrder($payOrderEntity);
        }

        return $orderEntity;
    }

    /**
     * @param int|OrderItem $idOrModel
     * @return \App\Entity\Shop\OrderItem|null
     */
    public function getOrderItem(int|OrderItem $idOrModel): ?\App\Entity\Shop\OrderItem
    {
        $item = $idOrModel;

        if (is_int($idOrModel)) {
            $item = OrderItem::query()->find($idOrModel);
        }

        if (!$item) {
            return null;
        }

        $orderItem = new \App\Entity\Shop\OrderItem($item);

        if ($item?->order?->status == 1 && $item->status != 5) {
            $ship = $this->getOrderItemShip($item);
            if ($ship) {
                $orderItem->setRender($ship->isCustomRender());
            }

            $orderItem->setTreasure($orderItem->render === false ? (string)$item->treasure : $ship->render());
            $orderItem->setWidget($item->widget);
        }
        $item->sku && $orderItem->setSku(new Sku($item->sku));
        $item->item && $orderItem->setItem(new \App\Entity\Shop\Item($item->item));
        $orderItem->setMessage($item?->sku?->repertoryItemSku?->message);
        return $orderItem;
    }

    /**
     * @param Collection $list
     * @return void
     * @throws \Throwable
     */
    private function autoReceiptItem(Collection $list): void
    {
        /**
         * @var OrderItem $orderItem
         */
        foreach ($list as $orderItem) {
            OrderItem::where("id", $orderItem->id)->update(['status' => 3, 'update_time' => Date::current()]);
            try {
                Db::transaction(function () use ($orderItem) {
                    $this->bill->unfreeze($orderItem->trade_no);
                }, \Kernel\Database\Const\Db::ISOLATION_SERIALIZABLE);
            } catch (\Throwable $e) {
            }
        }
    }

    /**
     * @param int|null $userId
     * @return void
     * @throws \Throwable
     */
    public function autoReceipt(?int $userId = null): void
    {
        $query = OrderItem::query()->whereIn("order_item.status", [1, 2])->where("order_item.auto_receipt_time", "<=", Date::current());

        $main = function () use ($query, $userId): Collection {
            return (clone $query)->get();
        };

        $supplier = function () use ($query, $userId): Collection {
            return (clone $query)->leftJoin("item", "order_item.item_id", "=", "item.id")
                ->leftJoin("repertory_item", "item.repertory_item_id", "=", "repertory_item.id")
                ->where("repertory_item.user_id", $userId)
                ->get("order_item.*");
        };

        $merchant = function () use ($query, $userId): Collection {
            return (clone $query)->where("order_item.user_id", $userId)->get("order_item.*");
        };

        $customer = function () use ($query, $userId): Collection {
            return (clone $query)->leftJoin("order", "order_item.order_id", "=", "order.id")
                ->where("order.customer_id", $userId)
                ->get("order_item.*");
        };

        $user = $userId > 0 ? User::query()->with("group")->find($userId) : null;

        if ($user) {
            $this->autoReceiptItem($customer());
            if ($user->group) {
                if ($user->group->is_merchant) {
                    $this->autoReceiptItem($merchant());
                }
                if ($user->group->is_supplier) {
                    $this->autoReceiptItem($supplier());
                }
            }
        } else {
            $this->autoReceiptItem($main());
        }
    }

    /**
     * @param int $orderItemId
     * @return void
     * @throws \Throwable
     */
    public function receipt(int $orderItemId): void
    {
        Db::transaction(function () use ($orderItemId) {
            /**
             * @var OrderItem $orderItem
             */
            $orderItem = OrderItem::query()->find($orderItemId);
            if (!$orderItem) {
                throw new ServiceException("订单不存在");
            }

            if (!in_array($orderItem->status, [1, 2, 4])) {
                throw new ServiceException("该订单无法确认收货");
            }

            $orderItem->status = 3;
            $orderItem->update_time = Date::current();
            $orderItem->save();
            $this->bill->unfreeze($orderItem->trade_no);
            \App\Model\OrderReport::query()->where("order_item_id", $orderItemId)->update(['status' => 3, "handle_type" => 4]);
        }, \Kernel\Database\Const\Db::ISOLATION_SERIALIZABLE);
    }

    /**
     * @param int|OrderItem $idOrModel
     * @return \Kernel\Plugin\Handle\Ship|null
     */
    public function getOrderItemShip(int|OrderItem $idOrModel): ?\Kernel\Plugin\Handle\Ship
    {
        $item = $idOrModel;

        if (is_int($idOrModel)) {
            $item = OrderItem::query()->find($idOrModel);
        }

        if (!$item) {
            return null;
        }

        /**
         * @var RepertoryItemSku $repertoryItemSku
         */
        $repertoryItemSku = $item->sku?->repertoryItemSku;
        /**
         * @var \App\Model\RepertoryOrder $repertoryOrder
         */
        $repertoryOrder = \App\Model\RepertoryOrder::query()->where("item_trade_no", $item->trade_no)->first();

        if (!$repertoryItemSku || !$repertoryOrder) {
            return null;
        }

        return $this->ship->getShip($repertoryItemSku->id, $repertoryOrder);
    }

    /**
     * @param \App\Model\Order $order
     * @param OrderItem $orderItem
     * @param int $balanceStatus
     * @param int $balanceFreeze
     * @return void
     */
    public function dividend(\App\Model\Order $order, OrderItem $orderItem, int $balanceStatus, int $balanceFreeze): void
    {
        try {
            if ($order->invite_id <= 0 || $order->invite_id == null || $orderItem->dividend_amount <= 0 || $orderItem->dividend_amount == null) {
                return;
            }

            $this->balance->add(
                userId: $order->invite_id,
                amount: (string)$orderItem->dividend_amount,
                type: \App\Const\Balance::TYPE_INVITE_DIVIDEND,
                isWithdraw: true,
                status: $balanceStatus,
                freeze: $balanceFreeze,
                tradeNo: $orderItem->trade_no
            );

            $this->lifetime->update($order->invite_id, "share_item_id", $orderItem->item_id);
            $this->lifetime->increment($order->invite_id, "share_item_count");
        } catch (\Throwable $e) {
        }
    }

    /**
     * @param string $ip
     * @param int $type
     * @param int $time
     * @param int $quantity
     * @param string $message
     * @return void
     * @throws JSONException
     */
    public function limiter(string $ip, int $type, int $time, int $quantity, string $message): void
    {
        $count = \App\Model\Order::query()
            ->where("create_ip", $ip)
            ->where("type", $type)
            ->where("create_time", ">", \date("Y-m-d H:i:s", time() - $time))
            ->count();

        if ($count >= $quantity) {
            throw new JSONException($message);
        }
    }

    /**
     * @param int $userId
     * @param int $type
     * @return void
     */
    public function clearUnpaidOrder(int $userId, int $type): void
    {
        \App\Model\Order::query()
            ->where("customer_id", $userId)
            ->where("type", $type)
            ->where("status", "!=", 1)
            ->delete();
    }
}