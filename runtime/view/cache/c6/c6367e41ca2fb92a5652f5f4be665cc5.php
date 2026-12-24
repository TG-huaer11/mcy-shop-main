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

/* Index/Checkout.html */
class __TwigTemplate_f8a0c1eb9246861bcc1e761a179f4a6d extends Template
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
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Header.html");
        yield "


<!-- Page Content -->
<div class=\"content\">
    <form method=\"POST\" onsubmit=\"return false;\">

        ";
        // line 8
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 8) == 3)) {
            // line 9
            yield "
            <div class=\"block block-rounded bg-gradient-blue render-pay\">
                <div class=\"block-header block-header-default\" style=\"display: none;\">
                    <h3 class=\"block-title pay-title\"
                        style=\"color: #8e7eff;\">";
            // line 13
            yield $this->extensions['App\View\Helper']->loadIcon("icon-fukuan");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("请在");
            yield "<span
                                class=\"hour\"></span><span class=\"minute\"></span><span
                                class=\"second\"></span>";
            // line 15
            yield $this->extensions['App\View\Helper']->i18n("内完成支付");
            yield "
                    </h3>
                </div>

                <div class=\"block-content block-content-full text-center\">
                    <span class=\"loading\">";
            // line 20
            yield $this->extensions['App\View\Helper']->i18n("正在加载，请稍等..");
            yield "</span>

                    <div class=\"pay-icon\" style=\"display: none;\"></div>

                    <div class=\"render-qrcode\" style=\"display: none;\">
                        <div class=\"qrcode-content\"></div>
                    </div>
                </div>
            </div>
        ";
        }
        // line 30
        yield "

        <!-- Shopping Cart -->
        <div class=\"block block-rounded bg-gradient-blue\">
            <div class=\"block-header block-header-default\">
                <h3 class=\"block-title\">";
        // line 35
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gouwuche1");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("商品列表");
        yield "</h3>
            </div>
            <div class=\"block-content block-content-full\">
                <table class=\"table table-borderless table-hover table-vcenter table-cart\">
                    <thead>
                    <tr>
                        <th class=\"text-center\" style=\"width: 60px;\"></th>
                        <th class=\"d-none d-md-table-cell\">";
        // line 42
        yield $this->extensions['App\View\Helper']->i18n("商品名称");
        yield "</th>
                        <th class=\"d-none d-md-table-cell\">";
        // line 43
        yield $this->extensions['App\View\Helper']->i18n("数量");
        yield "</th>
                        <th class=\"d-none d-sm-table-cell text-end\">";
        // line 44
        yield $this->extensions['App\View\Helper']->i18n("价格");
        yield "</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
        // line 48
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "type", [], "any", false, false, false, 48) == 0)) {
            // line 49
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "items", [], "any", false, false, false, 49));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 50
                yield "                            <tr>
                                <td style=\"width: 60px;\">
                                    <img class=\"img-fluid\" src=\"";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "sku", [], "any", false, false, false, 52), "thumb_url", [], "any", false, false, false, 52), "html", null, true);
                yield "\" alt=\"\"
                                         style=\"border-radius: 10px;\">
                                </td>
                                <td>
                                    <span class=\"h6\" style=\"color: #817ed6;\">";
                // line 56
                yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "item", [], "any", false, false, false, 56), "name", [], "any", false, false, false, 56));
                yield "</span>
                                    <div class=\"fs-sm fw-semibold\"
                                         style=\"color: #c520f0;\">";
                // line 58
                yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "sku", [], "any", false, false, false, 58), "name", [], "any", false, false, false, 58));
                yield "</div>
                                </td>
                                <td>
                                    <div>";
                // line 61
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 61), "html", null, true);
                yield "</div>
                                </td>
                                <td class=\"text-end\">
                                    <div class=\"fw-semibold\" style=\"color: #6f6fff;\">";
                // line 64
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "amount", [], "any", false, false, false, 64), "html", null, true);
                yield "</div>
                                </td>
                            </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 68
            yield "                    ";
        } else {
            // line 69
            yield "                        <tr>
                            <td style=\"width: 60px;\">
                                <img class=\"img-fluid\" src=\"";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "product", [], "any", false, false, false, 71), "icon", [], "any", false, false, false, 71), "html", null, true);
            yield "\" alt=\"\"
                                     style=\"border-radius: 10px;\">
                            </td>
                            <td>
                                <span class=\"h6\" style=\"color: #45c920;\">";
            // line 75
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "product", [], "any", false, false, false, 75), "name", [], "any", false, false, false, 75), "html", null, true);
            yield "</span>
                            </td>
                            <td>
                                <div>1</div>
                            </td>
                            <td class=\"text-end\">
                                <div class=\"fw-semibold\" style=\"color: #6f6fff;\">";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "total_amount", [], "any", false, false, false, 81), "html", null, true);
            yield "</div>
                            </td>
                        </tr>
                    ";
        }
        // line 85
        yield "
                    ";
        // line 86
        if (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 86)) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 86), "fee", [], "any", false, false, false, 86) > 0))) {
            // line 87
            yield "
                        <tr>
                            <td style=\"width: 60px;\">
                                <img class=\"img-fluid\" src=\"/assets/common/images/fee.png\" style=\"border-radius: 10px;\">
                            </td>
                            <td>
                                <span class=\"h6\" style=\"color: #45c920;\">交易手续费</span>
                                <div class=\"fs-sm fw-semibold\" style=\"color: #9091e7;\">平台交易时产生的必要手续费</div>
                            </td>
                            <td>
                                <div>-</div>
                            </td>
                            <td class=\"text-end\">
                                <div class=\"fw-semibold\" style=\"color: #6f6fff;\">";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 100), "fee", [], "any", false, false, false, 100), "html", null, true);
            yield "</div>
                            </td>
                        </tr>

                    ";
        }
        // line 105
        yield "
                    ";
        // line 106
        if (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 106)) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 106), "api_fee", [], "any", false, false, false, 106) > 0))) {
            // line 107
            yield "
                        <tr>
                            <td style=\"width: 60px;\">
                                <img class=\"img-fluid\" src=\"/assets/common/images/api.png\" style=\"border-radius: 10px;\">
                            </td>
                            <td>
                                <span class=\"h6\" style=\"color: #0f6cf9;\">API调用费</span>
                                <div class=\"fs-sm fw-semibold\" style=\"color: #f7ba67;\">调用稀有API产生此费用</div>
                            </td>
                            <td>
                                <div>-</div>
                            </td>
                            <td class=\"text-end\">
                                <div class=\"fw-semibold\" style=\"color: #6f6fff;\">";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 120), "api_fee", [], "any", false, false, false, 120), "html", null, true);
            yield "</div>
                            </td>
                        </tr>

                    ";
        }
        // line 125
        yield "
                    ";
        // line 126
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("INDEX_CHECKOUT_ITEM"), 1, ($context["order"] ?? null));
        yield "

                    <tr class=\"table-active\">
                        <td class=\"text-end\" colspan=\"4\">
                            <span class=\"h4 fw-semibold\" style=\"color: #ff5000;\">
                                ";
        // line 131
        $context["checkoutAmount"] = $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("INDEX_CHECKOUT_TOTAL_AMOUNT"), 1, ($context["order"] ?? null), (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 131))) ? (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 131), "trade_amount", [], "any", false, false, false, 131) + CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 131), "fee", [], "any", false, false, false, 131)) + CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 131), "api_fee", [], "any", false, false, false, 131))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "total_amount", [], "any", false, false, false, 131))));
        // line 132
        yield "                                ";
        if ((($context["checkoutAmount"] ?? null) > 0)) {
            // line 133
            yield "                                    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["checkoutAmount"] ?? null), "html", null, true);
            yield "
                                ";
        } else {
            // line 135
            yield "                                    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 135))) ? (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 135), "trade_amount", [], "any", false, false, false, 135) + CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 135), "fee", [], "any", false, false, false, 135)) + CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 135), "api_fee", [], "any", false, false, false, 135))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "total_amount", [], "any", false, false, false, 135))), "html", null, true);
            yield "
                                ";
        }
        // line 137
        yield "                             </span>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- END Shopping Cart -->
        ";
        // line 145
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 145) == 0)) {
            // line 146
            yield "
            ";
            // line 147
            if ( !(null === ($context["user"] ?? null))) {
                // line 148
                yield "                <!-- Balance Payment -->
                <div class=\"block block-rounded bg-gradient-blue\">
                    <div class=\"block-header block-header-default\">
                        <h3 class=\"block-title\">";
                // line 151
                yield $this->extensions['App\View\Helper']->loadIcon("icon-qianbao2");
                yield " ";
                yield $this->extensions['App\View\Helper']->i18n("余额支付");
                yield " <span
                                    class=\"text-success wallet-balance\">";
                // line 152
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "balance", [], "any", false, false, false, 152), "html", null, true);
                yield "</span></h3>
                    </div>
                    <div class=\"block-content block-content-full\">
                        <div class=\"pay-container\">
                            <div class=\"pay-list\">
                                <div class=\"pay-item wallet-balance-click\"><img
                                            src=\"/assets/common/images/balance.png\"><span>";
                // line 158
                yield $this->extensions['App\View\Helper']->i18n("我的钱包");
                yield "</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END Balance Payment -->
            ";
            }
            // line 166
            yield "
            <!-- Payment -->
            <div class=\"block block-rounded bg-gradient-blue\">
                <div class=\"block-header block-header-default\">
                    <h3 class=\"block-title\">";
            // line 170
            yield $this->extensions['App\View\Helper']->loadIcon("icon-fukuan");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("在线支付");
            yield "</h3>
                </div>
                <div class=\"block-content block-content-full\">
                    <div class=\"pay-container\">
                        <div class=\"pay-list\">
                            ";
            // line 175
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["pay"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 176
                yield "                                <div class=\"pay-item online-pay\"
                                     data-payId=\"";
                // line 177
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 177), "html", null, true);
                yield "\">
                                    <span class=\"pay-icon\"><img src=\"";
                // line 178
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 178), "html", null, true);
                yield "\"></span>
                                    <span class=\"pay-name\">";
                // line 179
                yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 179));
                yield "</span>
                                </div>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 182
            yield "                        </div>
                    </div>
                </div>
            </div>
            <!-- END Payment -->

            <!-- Submit Form -->
            <div class=\"shop-checkout-pay-btn\">
                <button type=\"button\" class=\"btn-pay-now\" disabled=\"disabled\">";
            // line 190
            yield $this->extensions['App\View\Helper']->loadIcon("icon-qingxuanze");
            yield "
                    ";
            // line 191
            yield $this->extensions['App\View\Helper']->i18n("请选择付款方式");
            yield "
                </button>
                <button type=\"button\"
                        class=\"btn-cancel-order\">";
            // line 194
            yield $this->extensions['App\View\Helper']->loadIcon("icon-quxiao");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("取消订单");
            yield "</button>
            </div>
            <!-- END Submit Form -->
        ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 197
($context["order"] ?? null), "status", [], "any", false, false, false, 197) == 2)) {
            // line 198
            yield "            <div class=\"block block-rounded bg-gradient-blue\">
                <div class=\"block-content block-content-full text-center\">
                    <span style=\"color: #a2b4c6;\" class=\" fs-4\">";
            // line 200
            yield $this->extensions['App\View\Helper']->i18n("订单已取消");
            yield "</span>
                </div>
            </div>
        ";
        }
        // line 204
        yield "
    </form>
</div>
<!-- END Page Content -->

";
        // line 209
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/index/checkout.js");
        yield "
";
        // line 210
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Index/Checkout.html";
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
        return array (  424 => 210,  420 => 209,  413 => 204,  406 => 200,  402 => 198,  400 => 197,  392 => 194,  386 => 191,  382 => 190,  372 => 182,  363 => 179,  359 => 178,  355 => 177,  352 => 176,  348 => 175,  338 => 170,  332 => 166,  321 => 158,  311 => 152,  305 => 151,  300 => 148,  298 => 147,  295 => 146,  293 => 145,  283 => 137,  276 => 135,  269 => 133,  266 => 132,  264 => 131,  256 => 126,  253 => 125,  245 => 120,  230 => 107,  228 => 106,  225 => 105,  217 => 100,  202 => 87,  200 => 86,  197 => 85,  190 => 81,  181 => 75,  174 => 71,  170 => 69,  167 => 68,  157 => 64,  151 => 61,  145 => 58,  140 => 56,  133 => 52,  129 => 50,  124 => 49,  122 => 48,  115 => 44,  111 => 43,  107 => 42,  95 => 35,  88 => 30,  75 => 20,  67 => 15,  60 => 13,  54 => 9,  52 => 8,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Checkout.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Checkout.html");
    }
}
