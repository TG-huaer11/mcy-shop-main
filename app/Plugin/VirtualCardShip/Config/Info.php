<?php
declare(strict_types=1);

use Kernel\Plugin\Const\Plugin;
use Kernel\Language\Language;

return [
    Plugin::NAME => Language::instance()->output("虚拟卡密"),
    Plugin::AUTHOR => '荔枝',
    Plugin::DESCRIPTION => '虚拟卡密自动发货插件：卡密增删改查、导入导出、超大卡密文件导入(支持亿行级)',
    Plugin::VERSION => '1.0.9',
    Plugin::ARCH => Plugin::ARCH_CLI | Plugin::ARCH_FPM,
    Plugin::TYPE => Plugin::TYPE_SHIP
];