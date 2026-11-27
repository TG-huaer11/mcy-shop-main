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

/* Index/Search.html */
class __TwigTemplate_f6f758a4a7d0bac3f56ea937f277899e extends Template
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

<style>
.tgks-back {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin: 0 0 14px;
  padding: 8px 14px;
  border-radius: 999px;
  background: #fff;
  border: 1px solid #e5e7eb;
  color: #4b5563;
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
  box-shadow: 0 2px 8px rgba(15,23,42,.04);
}
.tgks-back:hover {
  color: #5b6cff;
  border-color: rgba(91,108,255,.35);
}
html.theme-dark .tgks-back {
  background: #141a2a;
  border-color: #243049;
  color: #c7d0e0;
}
.tgks-search-page {
  max-width: 1100px;
  margin: 0 auto;
  padding: 16px 16px 40px;
}
</style>

<div class=\"content tgks-search-page\">
    <a href=\"/\" class=\"tgks-back\">← ";
        // line 36
        yield $this->extensions['App\View\Helper']->i18n("返回首页");
        yield "</a>

    <div class=\"input-group\">
        <input type=\"text\" class=\"form-control search-order-keyword\" style=\"padding: 15px;\"
               placeholder=\"输入下单时填写的联系方式（QQ/邮箱/手机）\">
        <span class=\"input-group-text search-order-btn\" style=\"cursor:pointer;\">
            <i class=\"fa fa-fw fa-search\"></i>
        </span>
    </div>
</div>

<div class=\"content tgks-search-page\" style=\"padding-top:0;\">
    <div class=\"block block-rounded overflow-hidden\">
        <div class=\"block-content tab-content overflow-hidden\">
            ";
        // line 50
        if (($context["order"] ?? null)) {
            // line 51
            yield "                ";
            if ((null === ($context["user"] ?? null))) {
                // line 52
                yield "                <div class=\"alert alert-warning alert-dismissible\" role=\"alert\">
                    <h3 class=\"alert-heading h4 my-2\">";
                // line 53
                yield $this->extensions['App\View\Helper']->i18n("安全提醒");
                yield "</h3>
                    <p class=\"mb-0\">
                        ";
                // line 55
                yield $this->extensions['App\View\Helper']->i18n("您目前以访客模式浏览，订单信息将临时保存于浏览器并仅显示一笔订单。为保障订单永久保存，请");
                yield "
                        <a class=\"alert-link\" href=\"/login\" target=\"_blank\">";
                // line 56
                yield $this->extensions['App\View\Helper']->i18n("注册或登录");
                yield "</a>。
                    </p>
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                </div>
                ";
            }
            // line 61
            yield "                <div>
                    <div class=\"order-card\">
                        <div class=\"order-header\">
                            <h3>";
            // line 64
            yield $this->extensions['App\View\Helper']->i18n("订单号");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "trade_no", [], "any", false, false, false, 64), "html", null, true);
            yield "</h3>
                        </div>
                        <div class=\"order-body\">
                            <div class=\"order-info\">
                                <span>";
            // line 68
            yield $this->extensions['App\View\Helper']->i18n("订单金额");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "total_amount", [], "any", false, false, false, 68), "html", null, true);
            yield "</span>
                                ";
            // line 69
            if (((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", true, true, false, 69) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 69))) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 69), "pay", [], "any", false, false, false, 69)))) {
                // line 70
                yield "                                <span class=\"order-pay-type\">";
                yield $this->extensions['App\View\Helper']->i18n("支付方式");
                yield ":
                                    <img src=\"";
                // line 71
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 71), "pay", [], "any", false, false, false, 71), "icon", [], "any", false, false, false, 71), "html", null, true);
                yield "\"><pay>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 71), "pay", [], "any", false, false, false, 71), "name", [], "any", false, false, false, 71), "html", null, true);
                yield "</pay>
                                </span>
                                ";
            }
            // line 74
            yield "                                <span>";
            yield $this->extensions['App\View\Helper']->i18n("支付状态");
            yield ": ";
            yield $this->extensions['App\View\User\Helper']->getOrderStatus(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 74));
            yield "</span>
                                <span>";
            // line 75
            yield $this->extensions['App\View\Helper']->i18n("下单时间");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "create_time", [], "any", false, false, false, 75), "html", null, true);
            yield "</span>
                                <span>";
            // line 76
            yield $this->extensions['App\View\Helper']->i18n("支付时间");
            yield ": ";
            (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_time", [], "any", false, false, false, 76))) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_time", [], "any", false, false, false, 76), "html", null, true)) : (yield "-"));
            yield "</span>
                            </div>
                        </div>
                    </div>
                </div>
                <table class=\"table table-striped table-vcenter table-responsive\">
                    <thead>
                    <tr>
                        <th>";
            // line 84
            yield $this->extensions['App\View\Helper']->i18n("物品列表");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 85
            yield $this->extensions['App\View\Helper']->i18n("状态");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\" style=\"width: 15%;\">";
            // line 86
            yield $this->extensions['App\View\Helper']->i18n("数量");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 87
            yield $this->extensions['App\View\Helper']->i18n("金额");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 88
            yield $this->extensions['App\View\Helper']->i18n("售后");
            yield "/";
            yield $this->extensions['App\View\Helper']->i18n("维权");
            yield "</th>
                        <th style=\"text-align: right\">";
            // line 89
            yield $this->extensions['App\View\Helper']->i18n("宝贝信息");
            yield "</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
            // line 93
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "items", [], "any", false, false, false, 93));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 94
                yield "                        <tr>
                            <td class=\"item-info flex-container\">
                                <div class=\"item-logo\"><img src=\"";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "item", [], "any", false, false, false, 96), "thumb_url", [], "any", false, false, false, 96), "html", null, true);
                yield "\"></div>
                                <div class=\"item-content\">
                                    <div class=\"item-name\">";
                // line 98
                yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "item", [], "any", false, false, false, 98), "name", [], "any", false, false, false, 98));
                yield "</div>
                                    <div class=\"item-sku-name\">";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "sku", [], "any", false, false, false, 99), "name", [], "any", false, false, false, 99)), "html", null, true);
                yield "</div>
                                </div>
                            </td>
                            <td class=\"d-none d-lg-table-cell text-center\">
                                ";
                // line 103
                yield $this->extensions['App\View\User\Helper']->getOrderItemStatus(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 103), CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 103));
                yield "
                            </td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">";
                // line 105
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 105), "html", null, true);
                yield "</td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">";
                // line 106
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "amount", [], "any", false, false, false, 106), "html", null, true);
                yield "</td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">
                                ";
                // line 108
                if ((((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 108) == 0) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 108) == 1)) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 108) == 2))) {
                    // line 109
                    yield "                                    <a href=\"/user/trade/order\" type=\"button\" class=\"btn btn-sm btn-primary\">
                                        <i class=\"fa fa-fw fa-xmark me-1\"></i>";
                    // line 110
                    yield $this->extensions['App\View\Helper']->i18n("申请售后");
                    yield "
                                    </a>
                                ";
                } else {
                    // line 112
                    yield " - ";
                }
                // line 113
                yield "                            </td>
                            <td style=\"text-align: right;padding-right: 0;\" data-tradeNo=\"";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "trade_no", [], "any", false, false, false, 114), "html", null, true);
                yield "\" data-id=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 114), "html", null, true);
                yield "\">
                                ";
                // line 115
                if (((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 115) == 1) && (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 115) != 5))) {
                    // line 116
                    yield "                                    <button type=\"button\" class=\"btn btn-sm btn-success btn-treasure-show\">
                                        <i class=\"fa fa-fw fa-hand me-1\"></i>";
                    // line 117
                    yield $this->extensions['App\View\Helper']->i18n("查看");
                    yield "
                                    </button>
                                    ";
                    // line 119
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "render", [], "any", false, false, false, 119) === false)) {
                        // line 120
                        yield "                                        <button type=\"button\" class=\"btn btn-sm btn-warning btn-treasure-copy\">
                                            <i class=\"fa fa-fw fa-copy me-1\"></i>";
                        // line 121
                        yield $this->extensions['App\View\Helper']->i18n("复制");
                        yield "
                                        </button>
                                        <button type=\"button\" class=\"btn btn-sm btn-info btn-treasure-download\" style=\"margin-right: 0;\">
                                            <i class=\"fa fa-fw fa-download me-1\"></i>";
                        // line 124
                        yield $this->extensions['App\View\Helper']->i18n("下载");
                        yield "
                                        </button>
                                    ";
                    }
                    // line 127
                    yield "                                ";
                } else {
                    yield " - ";
                }
                // line 128
                yield "                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 131
            yield "                    </tbody>
                </table>
            ";
        } else {
            // line 134
            yield "                <div style=\"margin: 20px auto 30px auto;text-align: center;\">";
            yield $this->extensions['App\View\Helper']->i18n("暂无订单");
            yield "</div>
            ";
        }
        // line 136
        yield "        </div>
    </div>
</div>

";
        // line 140
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/index/search.js");
        yield "
";
        // line 141
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Index/Search.html";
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
        return array (  336 => 141,  332 => 140,  326 => 136,  320 => 134,  315 => 131,  307 => 128,  302 => 127,  296 => 124,  290 => 121,  287 => 120,  285 => 119,  280 => 117,  277 => 116,  275 => 115,  269 => 114,  266 => 113,  263 => 112,  257 => 110,  254 => 109,  252 => 108,  246 => 106,  242 => 105,  237 => 103,  230 => 99,  226 => 98,  221 => 96,  217 => 94,  213 => 93,  206 => 89,  200 => 88,  196 => 87,  192 => 86,  188 => 85,  184 => 84,  171 => 76,  165 => 75,  158 => 74,  150 => 71,  145 => 70,  143 => 69,  136 => 68,  127 => 64,  122 => 61,  114 => 56,  110 => 55,  105 => 53,  102 => 52,  99 => 51,  97 => 50,  80 => 36,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Search.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Search.html");
    }
}
