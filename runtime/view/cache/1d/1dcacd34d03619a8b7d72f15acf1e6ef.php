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


/* 订单卡片字体缩小 */
.order-header h3 {
  font-size: 16px;
  margin: 0;
  word-break: break-all;
}
.order-info span {
  font-size: 13px;
  line-height: 1.6;
  margin-bottom: 4px;
}


/* 商品信息横排不换行 */
.item-info.flex-container {
  flex-wrap: nowrap;
  overflow: hidden;
}
.item-info .item-content {
  min-width: 0;
  flex: 1;
  overflow: hidden;
}
.item-info .item-content .item-name {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  font-size: 13px !important;
}
.item-info .item-content .item-sku-name {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  font-size: 11.5px;
}
/* 商品信息 */
.item-info .item-content .item-name {
  font-size: 14px !important;
  font-weight: 600;
  line-height: 1.4;
  margin-bottom: 2px;
}
.item-info .item-content .item-sku-name {
  font-size: 12px;
  line-height: 1.3;
}
.item-info .item-logo {
  width: 42px !important;
  height: 42px !important;
  margin-right: 8px !important;
}

/* 美化查看按钮 - 与整体蓝色风格一致 */
.btn-view-treasure {
  background: linear-gradient(135deg, #6c96f9 0%, #5a7de8 100%) !important;
  border: none !important;
  color: #fff !important;
  font-weight: 500;
  border-radius: 20px !important;
  padding: 6px 16px !important;
  font-size: 13px !important;
  box-shadow: 0 2px 8px rgba(108, 150, 249, 0.35);
  transition: all 0.2s ease;
}
.btn-view-treasure:hover,
.btn-view-treasure:focus {
  background: linear-gradient(135deg, #5a7de8 0%, #4a6dd8 100%) !important;
  color: #fff !important;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(108, 150, 249, 0.45);
}
.btn-view-treasure:active {
  transform: translateY(0);
}

/* 按钮区域整齐布局 */
.btn-treasure-wrap {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  justify-content: flex-end;
  align-items: center;
}
.btn-treasure-wrap .btn {
  font-size: 12px;
  padding: 4px 10px;
  white-space: nowrap;
  margin: 0 !important;
}

/* 宝贝信息标题：强制单行完整显示 */
.th-treasure,
th:last-child {
  white-space: nowrap !important;
  text-align: right !important;
  min-width: 64px;
  padding-left: 8px !important;
  padding-right: 10px !important;
  font-size: 13px;
}

/* 查看按钮始终靠右可见 */
.btn-treasure-wrap {
  display: flex;
  justify-content: flex-end;
  align-items: center;
}

/* 移动端优化：物品信息与按钮左右分布，不挤掉按钮 */
@media (max-width: 768px) {
  .order-header { padding: 10px 12px; }
  .order-header h3 { font-size: 15px; }
  .order-body { padding: 12px 14px; }
  .order-info span { font-size: 12.5px; }

  .table {
    display: block;
    overflow-x: auto;
  }
  .table thead,
  .table tbody,
  .table tr {
    display: block;
    width: 100%;
  }
  .table thead tr {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 4px;
  }
  .table thead th {
    border: none;
    padding: 4px 6px;
  }
  .table thead th:last-child {
    white-space: nowrap !important;
    flex-shrink: 0;
  }

  .table tbody tr {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #eee;
    padding: 8px 4px;
  }
  .table tbody td {
    border: none !important;
    padding: 4px 6px !important;
    display: block;
  }
  .table tbody td.item-info {
    flex: 1 1 auto;
    min-width: 0;
  }
  .table tbody td:last-child {
    flex: 0 0 auto;
    text-align: right;
  }
  .item-info .item-content .item-name,
  .item-info .item-content .item-sku-name {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
    font-size: 12.5px !important;
  }
}
</style>

<div class=\"content tgks-search-page\">
    <a href=\"/\" class=\"tgks-back\">← ";
        // line 208
        yield $this->extensions['App\View\Helper']->i18n("返回首页");
        yield "</a>
</div>

<div class=\"content tgks-search-page\" style=\"padding-top:0;\">
    <div class=\"block block-rounded overflow-hidden\">
        <div class=\"block-content tab-content overflow-hidden\">
            ";
        // line 214
        if (($context["order"] ?? null)) {
            // line 215
            yield "                ";
            if ((null === ($context["user"] ?? null))) {
                // line 216
                yield "                <div class=\"alert alert-warning alert-dismissible\" role=\"alert\">
                    <h3 class=\"alert-heading h4 my-2\">";
                // line 217
                yield $this->extensions['App\View\Helper']->i18n("安全提醒");
                yield "</h3>
                    <p class=\"mb-0\">
                        ";
                // line 219
                yield $this->extensions['App\View\Helper']->i18n("您目前以访客模式浏览，订单信息将临时保存于浏览器并仅显示一笔订单。为保障订单永久保存，请");
                yield "
                        <a class=\"alert-link\" href=\"/login\" target=\"_blank\">";
                // line 220
                yield $this->extensions['App\View\Helper']->i18n("注册或登录");
                yield "</a>。
                    </p>
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                </div>
                ";
            }
            // line 225
            yield "                <div>
                    <div class=\"order-card\">
                        <div class=\"order-header\">
                            <h3>";
            // line 228
            yield $this->extensions['App\View\Helper']->i18n("订单号");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "trade_no", [], "any", false, false, false, 228), "html", null, true);
            yield "</h3>
                        </div>
                        <div class=\"order-body\">
                            <div class=\"order-info\">
                                <span>";
            // line 232
            yield $this->extensions['App\View\Helper']->i18n("订单金额");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "total_amount", [], "any", false, false, false, 232), "html", null, true);
            yield "</span>
                                ";
            // line 233
            if (((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", true, true, false, 233) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 233))) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 233), "pay", [], "any", false, false, false, 233)))) {
                // line 234
                yield "                                <span class=\"order-pay-type\">";
                yield $this->extensions['App\View\Helper']->i18n("支付方式");
                yield ":
                                    <img src=\"";
                // line 235
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 235), "pay", [], "any", false, false, false, 235), "icon", [], "any", false, false, false, 235), "html", null, true);
                yield "\"><pay>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_order", [], "any", false, false, false, 235), "pay", [], "any", false, false, false, 235), "name", [], "any", false, false, false, 235), "html", null, true);
                yield "</pay>
                                </span>
                                ";
            }
            // line 238
            yield "                                <span>";
            yield $this->extensions['App\View\Helper']->i18n("支付状态");
            yield ": ";
            yield $this->extensions['App\View\User\Helper']->getOrderStatus(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 238));
            yield "</span>
                                <span>";
            // line 239
            yield $this->extensions['App\View\Helper']->i18n("下单时间");
            yield ": ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "create_time", [], "any", false, false, false, 239), "html", null, true);
            yield "</span>
                                <span>";
            // line 240
            yield $this->extensions['App\View\Helper']->i18n("支付时间");
            yield ": ";
            (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_time", [], "any", false, false, false, 240))) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "pay_time", [], "any", false, false, false, 240), "html", null, true)) : (yield "-"));
            yield "</span>
                            </div>
                        </div>
                    </div>
                </div>
                <table class=\"table table-striped table-vcenter table-responsive\">
                    <thead>
                    <tr>
                        <th>";
            // line 248
            yield $this->extensions['App\View\Helper']->i18n("物品列表");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 249
            yield $this->extensions['App\View\Helper']->i18n("状态");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\" style=\"width: 15%;\">";
            // line 250
            yield $this->extensions['App\View\Helper']->i18n("数量");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 251
            yield $this->extensions['App\View\Helper']->i18n("金额");
            yield "</th>
                        <th class=\"d-none d-lg-table-cell text-center\">";
            // line 252
            yield $this->extensions['App\View\Helper']->i18n("售后");
            yield "</th>
                        <th class=\"th-treasure\" style=\"text-align: right; white-space: nowrap;\">";
            // line 253
            yield $this->extensions['App\View\Helper']->i18n("宝贝信息");
            yield "</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
            // line 257
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "items", [], "any", false, false, false, 257));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 258
                yield "                        <tr>
                            <td class=\"item-info flex-container\">
                                <div class=\"item-logo\"><img src=\"";
                // line 260
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "item", [], "any", false, false, false, 260), "thumb_url", [], "any", false, false, false, 260), "html", null, true);
                yield "\"></div>
                                <div class=\"item-content\">
                                    <div class=\"item-name\">";
                // line 262
                yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "item", [], "any", false, false, false, 262), "name", [], "any", false, false, false, 262));
                yield "</div>
                                    <div class=\"item-sku-name\">";
                // line 263
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "sku", [], "any", false, false, false, 263), "name", [], "any", false, false, false, 263)), "html", null, true);
                yield "</div>
                                </div>
                            </td>
                            <td class=\"d-none d-lg-table-cell text-center\">
                                ";
                // line 267
                yield $this->extensions['App\View\User\Helper']->getOrderItemStatus(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 267), CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 267));
                yield "
                            </td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">";
                // line 269
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantity", [], "any", false, false, false, 269), "html", null, true);
                yield "</td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">";
                // line 270
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "amount", [], "any", false, false, false, 270), "html", null, true);
                yield "</td>
                            <td class=\"d-none d-lg-table-cell font-size-xl text-center fw-semibold\">
                                ";
                // line 272
                if ((((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 272) == 0) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 272) == 1)) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 272) == 2))) {
                    // line 273
                    yield "                                    <a href=\"/user/report/order\" type=\"button\" class=\"btn btn-sm btn-primary\">
                                        <i class=\"fa fa-fw fa-xmark me-1\"></i>";
                    // line 274
                    yield $this->extensions['App\View\Helper']->i18n("申请售后");
                    yield "
                                    </a>
                                ";
                } else {
                    // line 276
                    yield " - ";
                }
                // line 277
                yield "                            </td>
                            <td style=\"text-align: right;padding-right: 0; white-space: nowrap;\">
                                ";
                // line 279
                if ((((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 279) == 0) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 279) == 1)) || (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 279) == 2))) {
                    // line 280
                    yield "                                    <a href=\"/user/report/order\" class=\"btn btn-sm btn-outline-primary me-1\">
                                        ";
                    // line 281
                    yield $this->extensions['App\View\Helper']->i18n("售后");
                    yield "
                                    </a>
                                ";
                }
                // line 284
                yield "                                ";
                if (((CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "status", [], "any", false, false, false, 284) == 1) && (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "status", [], "any", false, false, false, 284) != 5))) {
                    // line 285
                    yield "                                    <div class=\"btn-treasure-wrap\" data-tradeNo=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["order"] ?? null), "trade_no", [], "any", false, false, false, 285), "html", null, true);
                    yield "\" data-id=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 285), "html", null, true);
                    yield "\">
                                        <button type=\"button\" class=\"btn btn-sm btn-view-treasure btn-treasure-show\">
                                            <i class=\"fa fa-fw fa-eye me-1\"></i>";
                    // line 287
                    yield $this->extensions['App\View\Helper']->i18n("查看");
                    yield "
                                        </button>
                                    </div>
                                ";
                } else {
                    // line 290
                    yield " - ";
                }
                // line 291
                yield "                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 294
            yield "                    </tbody>
                </table>
            ";
        } else {
            // line 297
            yield "                <div style=\"margin: 20px auto 30px auto;text-align: center;\">";
            yield $this->extensions['App\View\Helper']->i18n("暂无订单");
            yield "</div>
            ";
        }
        // line 299
        yield "        </div>
    </div>
</div>

";
        // line 303
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/index/search.js");
        yield "
";
        // line 304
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
        return array (  493 => 304,  489 => 303,  483 => 299,  477 => 297,  472 => 294,  464 => 291,  461 => 290,  454 => 287,  446 => 285,  443 => 284,  437 => 281,  434 => 280,  432 => 279,  428 => 277,  425 => 276,  419 => 274,  416 => 273,  414 => 272,  408 => 270,  404 => 269,  399 => 267,  392 => 263,  388 => 262,  383 => 260,  379 => 258,  375 => 257,  368 => 253,  364 => 252,  360 => 251,  356 => 250,  352 => 249,  348 => 248,  335 => 240,  329 => 239,  322 => 238,  314 => 235,  309 => 234,  307 => 233,  300 => 232,  291 => 228,  286 => 225,  278 => 220,  274 => 219,  269 => 217,  266 => 216,  263 => 215,  261 => 214,  252 => 208,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Search.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Search.html");
    }
}
