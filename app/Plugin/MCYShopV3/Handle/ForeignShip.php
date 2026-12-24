<?php
declare(strict_types=1);

namespace App\Plugin\MCYShopV3\Handle;

use App\Plugin\MCYShopV3\Util\Http;
use App\Plugin\MCYShopV3\Util\Ini;
use Kernel\Exception\HandleException;
use Kernel\Plugin\Entity\Item;
use Kernel\Plugin\Entity\Sku;
use Kernel\Plugin\Entity\Widget;

class ForeignShip extends \Kernel\Plugin\Abstract\ForeignShip
{

    /**
     * @param string $url
     * @param array $child
     * @param string $category
     * @param string $pid
     * @return Item
     * @throws HandleException
     * @throws \ReflectionException
     */
    private function createItem(string $url, array $child, string $category, string $pid): Item
    {
        $cover = (string)($child['cover'] ?? '');
        $pictureUrl = $cover !== '' ? ($url . $cover) : '';
        $options = ["code" => (string)($child['code'] ?? '')];
        $skus = [];

        // config：可能是数组、INI 文本或空
        $config = $child['config'] ?? [];
        if (!is_array($config)) {
            $config = Ini::toArray((string)$config);
        }
        if (!is_array($config)) {
            $config = [];
        }

        if (count($config) > 0 && isset($config['category']) && is_array($config['category'])) {
            foreach ($config['category'] as $name => $price) {
                $options['race'] = $name;
                $sku = new Sku($pid . ($child['id'] ?? '') . $name, (string)$name, $pictureUrl, $config['category'][$name] ?? 0);
                $sku->setOptions($options);
                $sku->setCost($config['category_factory'][$name] ?? 0);

                if ((int)($child['minimum'] ?? 0) > 0) {
                    $sku->setMarketControlMinNum((int)$child['minimum']);
                }
                if ((int)($child['maximum'] ?? 0) > 0) {
                    $sku->setMarketControlMaxNum((int)$child['maximum']);
                }
                if ((int)($child['purchase_count'] ?? 0) > 0) {
                    $sku->setMarketControlOnlyNum((int)$child['purchase_count']);
                }

                $skus[] = $sku;
            }
        } else {
            $sku = new Sku($pid . ($child['id'] ?? ''), (string)($child['name'] ?? ''), $pictureUrl, $child['price'] ?? 0);
            $sku->setOptions($options);
            $sku->setCost($child['factory_price'] ?? 0);
            if ((int)($child['minimum'] ?? 0) > 0) {
                $sku->setMarketControlMinNum((int)$child['minimum']);
            }
            if ((int)($child['maximum'] ?? 0) > 0) {
                $sku->setMarketControlMaxNum((int)$child['maximum']);
            }
            if ((int)($child['purchase_count'] ?? 0) > 0) {
                $sku->setMarketControlOnlyNum((int)$child['purchase_count']);
            }
            $skus[] = $sku;
        }

        $introduce = preg_replace_callback('/<img[^>]+src=["\']?([^"\'>]+)["\']?[^>]*>/i', function ($matches) use ($url) {
            $originalSrc = $matches[1];
            if (preg_match('/^(http:\/\/|https:\/\/)/i', $originalSrc)) {
                return $matches[0];
            }
            $newSrc = $url . "/" . ltrim($originalSrc, '/');
            return str_replace($originalSrc, $newSrc, $matches[0]);
        }, (string)($child['description'] ?? ''));

        $item = new Item($pid . ($child['id'] ?? ''), $category, (string)($child['name'] ?? ''), (string)$introduce, $pictureUrl, $skus);
        $item->setOptions(["code" => (string)($child['code'] ?? '')]);

        // widget：可能是 JSON 字符串，也可能已是数组
        $rawWidget = $child['widget'] ?? [];
        if (is_string($rawWidget)) {
            $widgets = json_decode(trim($rawWidget), true);
            $widgets = is_array($widgets) ? $widgets : [];
        } elseif (is_array($rawWidget)) {
            $widgets = $rawWidget;
        } else {
            $widgets = [];
        }

        if (count($widgets) > 0) {
            $wts = [];
            foreach ($widgets as $widget) {
                if (!is_array($widget)) {
                    continue;
                }
                $wget = new Widget(
                    (string)($widget['type'] ?? 'text'),
                    (string)($widget['cn'] ?? ''),
                    (string)($widget['name'] ?? ''),
                    (string)($widget['placeholder'] ?? '')
                );
                if (!empty($widget['regex']) && !empty($widget['error'])) {
                    $wget->setError((string)$widget['error']);
                    $wget->setRegex((string)$widget['regex']);
                }
                if (!empty($widget['dict'])) {
                    $wget->setData(str_replace(",", "\n", trim(trim((string)$widget['dict']), ",")));
                }
                $wts[] = $wget;
            }
            if (count($wts) > 0) {
                $item->setWidgets($wts);
            }
        }

        return $item;
    }

    /**
     * @return Item[]
     * @throws HandleException
     * @throws \ReflectionException
     */
    public function getItems(): array
    {
        $url = trim((string)$this->config['url'], "/");

        $this->plugin->log("getItems开始，url={$url}，pid=" . ($this->config['pid'] ?? ''));

        // 对方商品列表约 1.8MB，超时加大到 120 秒
        $list = Http::inst()->post(
            $this->plugin,
            $url . "/shared/commodity/items",
            (string)$this->config['pid'],
            (string)$this->config['key'],
            [],
            120
        );

        $this->plugin->log("getItems拿到分类数：" . (is_array($list) ? count($list) : 0));

        if (!is_array($list) || count($list) === 0) {
            throw new HandleException("对方没有任何商品可以对接，请联系对方站长");
        }

        $items = [];
        foreach ($list as $category) {
            if (!is_array($category)) {
                continue;
            }

            $children = $category['children'] ?? [];
            // 兼容：若某项本身就是商品（带 code、无 children）
            if (!is_array($children) || count($children) === 0) {
                if (!empty($category['code'])) {
                    try {
                        $items[] = $this->createItem(
                            $url,
                            $category,
                            (string)($category['name'] ?? '默认'),
                            (string)$this->config['pid']
                        );
                    } catch (\Throwable $e) {
                        $this->plugin->log("跳过商品 code=" . ($category['code'] ?? '') . "：" . $e->getMessage(), true);
                    }
                }
                continue;
            }

            $cateName = (string)($category['name'] ?? '默认');
            foreach ($children as $child) {
                if (!is_array($child) || empty($child['code'])) {
                    continue;
                }
                try {
                    $items[] = $this->createItem($url, $child, $cateName, (string)$this->config['pid']);
                } catch (\Throwable $e) {
                    $this->plugin->log("跳过商品 code=" . ($child['code'] ?? '') . "：" . $e->getMessage(), true);
                }
            }
        }

        $this->plugin->log("getItems解析完成，商品数：" . count($items));

        if (count($items) === 0) {
            throw new HandleException("上游有返回但解析不到可对接商品");
        }

        return $items;
    }

    /**
     * @param string $uniqueId
     * @param array $options
     * @return Item|null
     * @throws HandleException
     * @throws \ReflectionException
     */
    public function getItem(string $uniqueId, array $options = []): ?Item
    {
        $url = trim((string)$this->config['url'], "/");
        $list = Http::inst()->post(
            $this->plugin,
            $url . "/shared/commodity/item",
            (string)$this->config['pid'],
            (string)$this->config['key'],
            [
                (($this->config['version'] ?? 0) == 0 ? "code" : "sharedCode") => $options['code'] ?? ''
            ],
            60
        );

        if (($this->config['version'] ?? 0) == 0) {
            if ($list && is_array($list)) {
                return $this->createItem($url, $list, (string)($list['name'] ?? ''), (string)$this->config['pid']);
            }
        } else {
            if (isset($list[0]['children']) && is_array($list[0]['children']) && count($list[0]['children']) > 0) {
                return $this->createItem(
                    $url,
                    $list[0]['children'][0],
                    (string)($list[0]['name'] ?? ''),
                    (string)$this->config['pid']
                );
            }
        }
        return null;
    }
}