<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* Common/Sidebar.html */
class __TwigTemplate_0f770b7294c0327783ef53970bf59fb5 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!-- Sidebar Scrolling -->
<div class=\"js-sidebar-scroll pb-4\">
    <!-- Side Navigation -->
    <div class=\"content-side\">
        <ul class=\"nav-main\">
            <li class=\"nav-main-heading\">";
        // line 6
        yield $this->extensions['App\View\Helper']->i18n("我的购物");
        yield "</li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/trade/order"), "html", null, true);
        yield "\" href=\"/\" target=\"_blank\">
                    ";
        // line 10
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gouwuche1", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 11
        yield $this->extensions['App\View\Helper']->i18n("我要购物");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/trade/order"), "html", null, true);
        yield "\" href=\"/user/trade/order\">
                    ";
        // line 17
        yield $this->extensions['App\View\Helper']->loadIcon("icon-baby", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 18
        yield $this->extensions['App\View\Helper']->i18n("已买到的宝贝");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/report/order"), "html", null, true);
        yield "\" href=\"/user/report/order\">
                    ";
        // line 24
        yield $this->extensions['App\View\Helper']->loadIcon("icon-Fxjsjyqx", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 25
        yield $this->extensions['App\View\Helper']->i18n("消费维权");
        yield "</span>
                </a>
            </li>


            <li class=\"nav-main-heading\">";
        // line 30
        yield $this->extensions['App\View\Helper']->i18n("我的钱包");
        yield "</li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/recharge"), "html", null, true);
        yield "\" href=\"/user/recharge\">
                    ";
        // line 34
        yield $this->extensions['App\View\Helper']->loadIcon("icon-jifenchongzhi", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 35
        yield $this->extensions['App\View\Helper']->i18n("余额充值");
        yield "</span>

                    <span class=\"nav-main-link-badge badge rounded-pill bg-success user-balance-amount\">";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "balance", [], "any", false, false, false, 37), "html", null, true);
        yield "</span>
                </a>

            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/transfer"), "html", null, true);
        yield "\" href=\"/user/transfer\">
                    ";
        // line 44
        yield $this->extensions['App\View\Helper']->loadIcon("icon-zhuanzhang", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 45
        yield $this->extensions['App\View\Helper']->i18n("匿名转账");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/withdraw"), "html", null, true);
        yield "\" href=\"/user/withdraw\">
                    ";
        // line 51
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tixian1", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 52
        yield $this->extensions['App\View\Helper']->i18n("法币兑换");
        yield "</span>

                    <span class=\"nav-main-link-badge badge rounded-pill bg-primary user-withdraw-amount\">";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "withdraw_amount", [], "any", false, false, false, 54), "html", null, true);
        yield "</span>
                </a>


            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 61
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/bill"), "html", null, true);
        yield "\" href=\"/user/bill\">
                    ";
        // line 62
        yield $this->extensions['App\View\Helper']->loadIcon("icon-zhangdan", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 63
        yield $this->extensions['App\View\Helper']->i18n("账单记录");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/bank/card"), "html", null, true);
        yield "\" href=\"/user/bank/card\">
                    ";
        // line 69
        yield $this->extensions['App\View\Helper']->loadIcon("icon-yinhangka1", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 70
        yield $this->extensions['App\View\Helper']->i18n("收款方式");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-heading\">";
        // line 74
        yield $this->extensions['App\View\Helper']->i18n("个人中心");
        yield "</li>

            ";
        // line 76
        if ((null === CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 76))) {
            // line 77
            yield "            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
            // line 78
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/merchant/open"), "html", null, true);
            yield "\" href=\"/user/merchant/open\">
                    ";
            // line 79
            yield $this->extensions['App\View\Helper']->loadIcon("icon-woyaokaidian", "nav-main-link-icon");
            yield " <span
                            class=\"nav-main-link-name\">";
            // line 80
            yield $this->extensions['App\View\Helper']->i18n("开通商家");
            yield "</span>
                </a>
            </li>
            ";
        }
        // line 84
        yield "
            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/personal"), "html", null, true);
        yield "\" href=\"/user/personal\">
                    ";
        // line 87
        yield $this->extensions['App\View\Helper']->loadIcon("icon-cdp-gerenxinxi", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 88
        yield $this->extensions['App\View\Helper']->i18n("我的资料");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 93
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/inviter"), "html", null, true);
        yield "\" href=\"/user/inviter\">
                    ";
        // line 94
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangpintuiguang", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 95
        yield $this->extensions['App\View\Helper']->i18n("推广返利");
        yield "</span>
                </a>
            </li>

            <li class=\"nav-main-item\">
                <a class=\"nav-main-link ";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/security"), "html", null, true);
        yield "\" href=\"/user/security\">
                    ";
        // line 101
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3", "nav-main-link-icon");
        yield " <span
                            class=\"nav-main-link-name\">";
        // line 102
        yield $this->extensions['App\View\Helper']->i18n("安全中心");
        yield "</span>
                </a>
            </li>


            ";
        // line 107
        if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 107), "is_merchant", [], "any", false, false, false, 107) == 1) || (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 107), "is_supplier", [], "any", false, false, false, 107) == 1))) {
            // line 108
            yield "
                ";
            // line 109
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 109), "is_merchant", [], "any", false, false, false, 109) == 1)) {
                // line 110
                yield "                    <li class=\"nav-main-heading\">";
                yield $this->extensions['App\View\Helper']->i18n("我的店铺");
                yield "</li>
                    <li class=\"nav-main-item ";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->submenuOpen(["/user/shop/category", "/user/shop/item", "/user/shop/supply", "/user/shop/item/markup", "/user/shop/order", "/user/shop/order/summary"]), "html", null, true);
                yield "\">
                        <a class=\"nav-main-link nav-main-link-submenu\" data-toggle=\"submenu\" aria-haspopup=\"true\"
                           aria-expanded=\"true\" href=\"#\">
                            ";
                // line 114
                yield $this->extensions['App\View\Helper']->loadIcon("icon-shangpinguanli1", "nav-main-link-icon");
                yield "
                            <span class=\"nav-main-link-name\">";
                // line 115
                yield $this->extensions['App\View\Helper']->i18n("商品管理");
                yield "</span>
                        </a>
                        <ul class=\"nav-main-submenu\">
                            <li class=\"nav-main-item \">
                                <a class=\"nav-main-link ";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/category"), "html", null, true);
                yield "\"
                                   href=\"/user/shop/category\">
                                    ";
                // line 121
                yield $this->extensions['App\View\Helper']->loadIcon("icon-shangpinleibie", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 122
                yield $this->extensions['App\View\Helper']->i18n("分类管理");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 127
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/item"), "html", null, true);
                yield "\" href=\"/user/shop/item\">
                                    ";
                // line 128
                yield $this->extensions['App\View\Helper']->loadIcon("icon-shangpinguanli", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 129
                yield $this->extensions['App\View\Helper']->i18n("商品管理");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 134
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/order"), "html", null, true);
                yield "\" href=\"/user/shop/order\">
                                    ";
                // line 135
                yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdan1", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 136
                yield $this->extensions['App\View\Helper']->i18n("订单管理");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 141
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/order/summary"), "html", null, true);
                yield "\" href=\"/user/shop/order/summary\">
                                    ";
                // line 142
                yield $this->extensions['App\View\Helper']->loadIcon("icon-shujuhuizong", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 143
                yield $this->extensions['App\View\Helper']->i18n("订单汇总");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 148
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/item/markup"), "html", null, true);
                yield "\"
                                   href=\"/user/shop/item/markup\">
                                    ";
                // line 150
                yield $this->extensions['App\View\Helper']->loadIcon("icon-jiage", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 151
                yield $this->extensions['App\View\Helper']->i18n("同步模版");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 156
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/supply"), "html", null, true);
                yield "\"
                                   href=\"/user/shop/supply\">
                                    ";
                // line 158
                yield $this->extensions['App\View\Helper']->loadIcon("icon-huowu", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 159
                yield $this->extensions['App\View\Helper']->i18n("货源市场");
                yield "</span>
                                </a>
                            </li>

                            <li class=\"nav-main-item\">
                                <a class=\"nav-main-link ";
                // line 164
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/shop/supply/order"), "html", null, true);
                yield "\"
                                   href=\"/user/shop/supply/order\">
                                    ";
                // line 166
                yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdanguanli", "nav-main-link-icon");
                yield "
                                    <span class=\"nav-main-link-name\">";
                // line 167
                yield $this->extensions['App\View\Helper']->i18n("货源订单");
                yield "</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 173
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/user"), "html", null, true);
                yield "\" href=\"/user/user\">
                            ";
                // line 174
                yield $this->extensions['App\View\Helper']->loadIcon("icon-huiyuanguanli", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 175
                yield $this->extensions['App\View\Helper']->i18n("会员管理");
                yield "</span>
                        </a>
                    </li>
                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 179
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/user/level"), "html", null, true);
                yield "\" href=\"/user/user/level\">
                            ";
                // line 180
                yield $this->extensions['App\View\Helper']->loadIcon("icon-huiyuandengji", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 181
                yield $this->extensions['App\View\Helper']->i18n("会员等级");
                yield "</span>
                        </a>
                    </li>
                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 185
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/config"), "html", null, true);
                yield "\" href=\"/user/config\">
                            ";
                // line 186
                yield $this->extensions['App\View\Helper']->loadIcon("icon-shezhi3", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 187
                yield $this->extensions['App\View\Helper']->i18n("店铺设置");
                yield "</span>
                        </a>
                    </li>

                ";
            }
            // line 192
            yield "
                ";
            // line 193
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 193), "is_supplier", [], "any", false, false, false, 193) == 1)) {
                // line 194
                yield "                    <li class=\"nav-main-heading\">";
                yield $this->extensions['App\View\Helper']->i18n("供货商");
                yield "</li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 197
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/repertory/item"), "html", null, true);
                yield "\" href=\"/user/repertory/item\">
                            ";
                // line 198
                yield $this->extensions['App\View\Helper']->loadIcon("icon-m_whms", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 199
                yield $this->extensions['App\View\Helper']->i18n("货源管理");
                yield "</span>
                        </a>
                    </li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 204
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/repertory/item/markup"), "html", null, true);
                yield "\" href=\"/user/repertory/item/markup\">
                            ";
                // line 205
                yield $this->extensions['App\View\Helper']->loadIcon("icon-jiage", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 206
                yield $this->extensions['App\View\Helper']->i18n("同步模版");
                yield "</span>
                        </a>
                    </li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 211
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/repertory/report/order"), "html", null, true);
                yield "\" href=\"/user/repertory/report/order\">
                            ";
                // line 212
                yield $this->extensions['App\View\Helper']->loadIcon("icon-tousu", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 213
                yield $this->extensions['App\View\Helper']->i18n("维权订单");
                yield "</span>
                        </a>
                    </li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 218
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/repertory/order"), "html", null, true);
                yield "\" href=\"/user/repertory/order\">
                            ";
                // line 219
                yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdan", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 220
                yield $this->extensions['App\View\Helper']->i18n("仓库订单");
                yield "</span>
                        </a>
                    </li>

                ";
            }
            // line 225
            yield "
                ";
            // line 226
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 226), "is_merchant", [], "any", false, false, false, 226) == 1)) {
                // line 227
                yield "                    <li class=\"nav-main-heading\">";
                yield $this->extensions['App\View\Helper']->i18n("收款功能");
                yield "</li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 230
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/pay"), "html", null, true);
                yield "\" href=\"/user/pay\">
                            ";
                // line 231
                yield $this->extensions['App\View\Helper']->loadIcon("icon-zhifu", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 232
                yield $this->extensions['App\View\Helper']->i18n("支付接口");
                yield "</span>
                        </a>
                    </li>

                    <li class=\"nav-main-item\">
                        <a class=\"nav-main-link ";
                // line 237
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/pay/order"), "html", null, true);
                yield "\" href=\"/user/pay/order\">
                            ";
                // line 238
                yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdan4", "nav-main-link-icon");
                yield " <span
                                    class=\"nav-main-link-name\">";
                // line 239
                yield $this->extensions['App\View\Helper']->i18n("收款记录");
                yield "</span>
                        </a>
                    </li>

                ";
            }
            // line 244
            yield "
                <li class=\"nav-main-heading\">";
            // line 245
            yield $this->extensions['App\View\Helper']->i18n("我的应用");
            yield "</li>

                <li class=\"nav-main-item\">
                    <a class=\"nav-main-link ";
            // line 248
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/plugin"), "html", null, true);
            yield "\" href=\"/user/plugin\">
                        ";
            // line 249
            yield $this->extensions['App\View\Helper']->loadIcon("icon-chajianhua", "nav-main-link-icon");
            yield "
                        <span class=\"nav-main-link-name\">";
            // line 250
            yield $this->extensions['App\View\Helper']->i18n("插件管理");
            yield "</span>
                    </a>
                </li>

                ";
            // line 254
            yield $this->extensions['App\View\User\Helper']->getPluginMenus(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "id", [], "any", false, false, false, 254));
            yield "

            ";
        }
        // line 257
        yield "

        </ul>
    </div>
    <!-- END Side Navigation -->
</div>
<!-- END Sidebar Scrolling -->";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Common/Sidebar.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  620 => 257,  614 => 254,  607 => 250,  603 => 249,  599 => 248,  593 => 245,  590 => 244,  582 => 239,  578 => 238,  574 => 237,  566 => 232,  562 => 231,  558 => 230,  551 => 227,  549 => 226,  546 => 225,  538 => 220,  534 => 219,  530 => 218,  522 => 213,  518 => 212,  514 => 211,  506 => 206,  502 => 205,  498 => 204,  490 => 199,  486 => 198,  482 => 197,  475 => 194,  473 => 193,  470 => 192,  462 => 187,  458 => 186,  454 => 185,  447 => 181,  443 => 180,  439 => 179,  432 => 175,  428 => 174,  424 => 173,  415 => 167,  411 => 166,  406 => 164,  398 => 159,  394 => 158,  389 => 156,  381 => 151,  377 => 150,  372 => 148,  364 => 143,  360 => 142,  356 => 141,  348 => 136,  344 => 135,  340 => 134,  332 => 129,  328 => 128,  324 => 127,  316 => 122,  312 => 121,  307 => 119,  300 => 115,  296 => 114,  290 => 111,  285 => 110,  283 => 109,  280 => 108,  278 => 107,  270 => 102,  266 => 101,  262 => 100,  254 => 95,  250 => 94,  246 => 93,  238 => 88,  234 => 87,  230 => 86,  226 => 84,  219 => 80,  215 => 79,  211 => 78,  208 => 77,  206 => 76,  201 => 74,  194 => 70,  190 => 69,  186 => 68,  178 => 63,  174 => 62,  170 => 61,  160 => 54,  155 => 52,  151 => 51,  147 => 50,  139 => 45,  135 => 44,  131 => 43,  122 => 37,  117 => 35,  113 => 34,  109 => 33,  103 => 30,  95 => 25,  91 => 24,  87 => 23,  79 => 18,  75 => 17,  71 => 16,  63 => 11,  59 => 10,  55 => 9,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Sidebar.html", "/www/wwwroot/mcy-shop-main/app/View/User/Common/Sidebar.html");
    }
}
