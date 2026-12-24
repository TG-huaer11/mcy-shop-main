<?php
declare (strict_types=1);

namespace App\Plugin\MCYShopV3\Handle;

use App\Plugin\MCYShopV3\Util\Http;
use Kernel\Exception\HandleException;

class Ship extends \Kernel\Plugin\Abstract\Ship
{

    /**
     * @return string
     * @throws HandleException
     * @throws \Throwable
     */
    public function delivery(): string
    {
        $requestNo = substr((string)$this->order->trade_no, -19);
        $post = [
            "shared_code" => $this->options["code"],
            "num" => $this->order->quantity,
            "race" => $this->options["race"] ?? "",
            "request_no" => $requestNo
        ];
        $widgets = (array)json_decode((string)$this->order->widget, true) ?: [];

        foreach ($widgets as $key => $widget) {
            $post[$key] = is_array($widget) ? ($widget['value'] ?? '') : $widget;
        }

        $base = rtrim((string)$this->config['url'], "/");
        try {
            $trade = Http::inst()->post($this->plugin, $base . "/shared/commodity/trade", $this->config['pid'], $this->config['key'], $post);
            $secret = $this->usableSecret($trade);
            if ($secret !== null) {
                return $this->commit($secret);
            }
            $pulled = $this->pullByRequestNo($base, $requestNo);
            if ($pulled['state'] === 'shipped') {
                return $this->commit($pulled['secret']);
            }
            return $this->pending("上游已接单，正在发货，请稍后刷新订单");
        } catch (\Throwable $e) {
            $pulled = $this->recover($base, $requestNo, $e);
            if ($pulled['state'] === 'shipped') {
                $this->plugin->log("下单结果丢失，已按请求号 {$requestNo} 找回卡密");
                return $this->commit($pulled['secret']);
            }
            if ($pulled['state'] === 'pending' || $this->uncertain($e)) {
                $this->plugin->log("上游结果未确认，订单保持待发货，请求号 {$requestNo}：" . $e->getMessage());
                return $this->pending("上游结果确认中，请稍后点重新取货，勿当失败重买");
            }
            throw $e;
        }
    }

    /**
     * @param array $trade
     * @return string|null
     */
    private function usableSecret(array $trade): ?string
    {
        $secret = trim((string)($trade['secret'] ?? ''));
        $deliveryStatus = array_key_exists('delivery_status', $trade) ? (int)$trade['delivery_status'] : null;
        if ($deliveryStatus === 0 || !$this->isRealSecret($secret)) {
            return null;
        }
        return $secret;
    }

    /**
     * @param string $base
     * @param string $requestNo
     * @param \Throwable $e
     * @return array{state:string,secret:string}
     */
    private function recover(string $base, string $requestNo, \Throwable $e): array
    {
        $delays = [0, 800000, 1800000, 3000000];
        $last = ['state' => 'unknown', 'secret' => ''];
        foreach ($delays as $i => $us) {
            if ($us > 0) {
                usleep($us);
            }
            $last = $this->pullByRequestNo($base, $requestNo);
            if ($last['state'] === 'shipped' || $last['state'] === 'pending') {
                return $last;
            }
            if ($i === 0 && !$this->uncertain($e)) {
                return $last;
            }
        }
        return $last;
    }

    /**
     * @param string $base
     * @param string $requestNo
     * @return array{state:string,secret:string}
     */
    private function pullByRequestNo(string $base, string $requestNo): array
    {
        try {
            $data = Http::inst()->post($this->plugin, $base . "/shared/commodity/queryByRequest", $this->config['pid'], $this->config['key'], [
                "request_no" => $requestNo
            ]);
        } catch (\Throwable $e) {
            $this->plugin->log("按请求号查单失败 {$requestNo}：" . $e->getMessage());
            return ['state' => 'unknown', 'secret' => ''];
        }
        if (empty($data['found'])) {
            return ['state' => 'missing', 'secret' => ''];
        }
        $secret = trim((string)($data['secret'] ?? ''));
        if ((int)($data['delivery_status'] ?? 0) === 1 && $this->isRealSecret($secret)) {
            return ['state' => 'shipped', 'secret' => $secret];
        }
        return ['state' => 'pending', 'secret' => ''];
    }

    private function isRealSecret(string $secret): bool
    {
        if ($secret === '') {
            return false;
        }
        foreach (['上游发货遇到问题', '正在发货中', '请耐心等待', '人工审核', '商家正在处理'] as $placeholder) {
            if (str_contains($secret, $placeholder)) {
                return false;
            }
        }
        return true;
    }

    private function uncertain(\Throwable $e): bool
    {
        $msg = $e->getMessage();
        return str_starts_with($msg, 'UNCERTAIN:')
            || stripos($msg, 'timed out') !== false
            || stripos($msg, 'curl') !== false
            || stripos($msg, 'request id already exists') !== false
            || str_contains($msg, '请求号');
    }

    private function commit(string $secret): string
    {
        $this->order->status = 1;
        $this->order->contents = $secret;
        $this->order->save();
        return $secret;
    }

    private function pending(string $message): string
    {
        $this->order->status = 0;
        $this->order->contents = $message;
        $this->order->save();
        return $message;
    }

    /**
     * 按上游订单号查一次。这个站点没有 queryByRequest。
     * @param string $tradeNo
     * @return string
     * @throws \Throwable
     */
    public function queryOnly(string $tradeNo = ''): string
    {
        $tradeNo = trim($tradeNo);
        if (!preg_match('/^[A-Za-z0-9]{6,32}$/', $tradeNo)) {
            throw new \Kernel\Exception\HandleException("请填写上游订单号。该站点只能用 /shared/commodity/query 的 tradeNo 查单，不会重新购买");
        }
        $base = rtrim((string)$this->config['url'], "/");
        $data = Http::inst()->post($this->plugin, $base . "/shared/commodity/query", $this->config['pid'], $this->config['key'], [
            "tradeNo" => $tradeNo
        ], 8);
        $secret = trim((string)($data['secret'] ?? ''));
        if ($this->isRealSecret($secret)) {
            return $this->commit($secret);
        }
        throw new \Kernel\Exception\HandleException("已查到上游订单，但还没有发货内容");
    }

    public function stock(): int|string
    {
        try {
            if (!isset($this->options["code"])) {
                return 0;
            }
            if ($this->config['version'] == 0) {
                $post = Http::inst()->post($this->plugin, trim($this->config['url'], "/") . "/shared/commodity/stock", $this->config['pid'], $this->config['key'], [
                    "code" => $this->options["code"],
                    "race" => $this->options["race"] ?? ""
                ]);

                return $post['stock'] ?? 0;
            } else {
                $post = Http::inst()->post($this->plugin, trim($this->config['url'], "/") . "/shared/commodity/inventory", $this->config['pid'], $this->config['key'], [
                    "sharedCode" => $this->options["code"],
                    "race" => $this->options["race"] ?? ""
                ]);

                if (isset($post['delivery_way']) && $post['delivery_way'] == 1) {
                    return "在线发货";
                }
                return $post['count'] ?? 0;
            }
        } catch (\Throwable $e) {
            $this->plugin->log("[{$this->item->name}({$this->sku->name})]" . $e->getMessage());
            return 0;
        }
    }

    /**
     * @param int $quantity
     * @return bool
     * @throws \ReflectionException
     */
    public function hasEnoughStock(int $quantity = 1): bool
    {
        try {
            if (!isset($this->options["code"])) {
                return false;
            }
            if ($this->config['version'] == 0) {
                $post = Http::inst()->post($this->plugin, trim($this->config['url'], "/") . "/shared/commodity/stock", $this->config['pid'], $this->config['key'], [
                    "code" => $this->options["code"],
                    "race" => $this->options["race"] ?? ""
                ]);
                return $post['stock'] >= $quantity;
            } else {
                Http::inst()->post($this->plugin, trim($this->config['url'], "/") . "/shared/commodity/inventoryState", $this->config['pid'], $this->config['key'], [
                    "shared_code" => $this->options["code"],
                    "race" => $this->options["race"] ?? "",
                    "num" => $quantity
                ]);
                return true;
            }
        } catch (\Throwable $e) {
            $this->plugin->log("[{$this->item->name}({$this->sku->name})]" . $e->getMessage());
            $msg = $e->getMessage();
            if (str_starts_with($msg, 'UNCERTAIN:') || stripos($msg, 'timed out') !== false || stripos($msg, 'curl') !== false) {
                return true;
            }
            return false;
        }
    }
}