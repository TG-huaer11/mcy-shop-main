<?php
declare (strict_types=1);

namespace App\Plugin\MCYShopV3\Util;

use Kernel\Component\Singleton;
use Kernel\Exception\HandleException;
use Kernel\Plugin\Entity\Plugin;
use Kernel\Util\Str;

class Http
{
    use Singleton;

    /**
     * @param Plugin $plugin
     * @param string $url
     * @param string $appId
     * @param string $appKey
     * @param array $data
     * @return array
     * @throws HandleException
     * @throws \ReflectionException
     */
    public function post(Plugin $plugin, string $url, string $appId, string $appKey, array $data = [], int $timeout = 20): array
    {
        $data = array_merge($data, ["app_id" => $appId, "app_key" => $appKey]);
        $data['sign'] = Str::generateSignature($data, $appKey);
        $timeout = max(2, $timeout);
        try {
            $plugin->log("准备调用API：{$url}，APPID：{$appId}，请求数据如下：");
            $plugin->log($data);
            $response = \Kernel\Util\Http::make()->post($url, [
                "form_params" => $data,
                "connect_timeout" => min(3, $timeout),
                "timeout" => $timeout,
                "http_errors" => false,
            ]);
            $contents = (string)$response->getBody();
            $plugin->log("请求结束，API接口返回数据：{$contents}");
            $result = json_decode($contents, true);
            if (!is_array($result)) {
                throw new HandleException("UNCERTAIN:上游返回非JSON");
            }
            if (!isset($result['code']) || (int)$result['code'] !== 200) {
                $msg = isset($result['msg']) ? strip_tags((string)$result['msg']) : "连接失败#0";
                $plugin->log($msg, true);
                throw new HandleException($msg);
            }
            return (array)($result['data'] ?? []);
        } catch (HandleException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $plugin->log("[{$url}]->" . $e->getMessage(), true);
            throw new HandleException("UNCERTAIN:" . $e->getMessage());
        }
    }
}