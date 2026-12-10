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

/* Index/Item.html */
class __TwigTemplate_80708f8c47637ac67ae0afab79927b00 extends Template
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
";
        // line 2
        yield $this->extensions['App\View\Helper']->multiHook([$this->extensions['App\View\Helper']->usr(), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "supplier_id", [], "any", false, false, false, 2)], $this->extensions['App\View\Helper']->point("INDEX_ITEM_HEAD"), 1, ($context["item"] ?? null));
        yield "

<script>setVar(\"item\", ";
        // line 4
        yield json_encode(($context["item"] ?? null));
        yield ");</script>
<!-- Page Content -->
<div class=\"content\">


    <div class=\"row\">

        <div class=\"col-xl-12 order-xl-0\">
            <!-- Product -->
            <div class=\"block block-rounded\">
                <div class=\"block-content\">
                    <!-- Vitals -->
                    <div class=\"row items-push\">
                        <div class=\"col-md-5\">
                            <!-- Images -->
                            <div class=\"row g-sm js-gallery img-fluid-100\">
                                <div class=\"col-12 mb-1 item-image-main animate-height-change\">
                                    <a class=\"img-link img-link-zoom-in img-lightbox\">
                                        <img class=\"img-fluid item-image-show\" src=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->getSkuMainImg(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 22)), "html", null, true);
        yield "\">
                                    </a>
                                </div>
                                <div class=\"col-12 mb-3 item-image-list\">

                                    ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 27));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["sku"]) {
            // line 28
            yield "                                        ";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "picture_url", [], "any", false, false, false, 28)) {
                // line 29
                yield "                                            <a data-skuId=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "id", [], "any", false, false, false, 29), "html", null, true);
                yield "\"
                                               class=\"sku-image-btn";
                // line 30
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "id", [], "any", false, false, false, 30), "html", null, true);
                yield " item-image-sku-mini ";
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 30)) ? ("image-active") : (""));
                yield "\">
                                                <img src=\"";
                // line 31
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "thumb_url", [], "any", false, false, false, 31), "html", null, true);
                yield "\" data-src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "picture_url", [], "any", false, false, false, 31), "html", null, true);
                yield "\">
                                            </a>
                                        ";
            }
            // line 34
            yield "                                    ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['sku'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 35
        yield "
                                </div>
                            </div>
                            <!-- END Images -->
                        </div>
                        <div class=\"col-md-7 product-info-area\">
                            <!-- Info -->
                            <div class=\"d-flex justify-content-between align-items-center item-title-content\">
                                <div>
                                    <div class=\"fs-4 fw-semibold\">";
        // line 44
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "name", [], "any", false, false, false, 44));
        yield "</div>
                                    <div class=\"fs-sm text-muted\">";
        // line 45
        yield $this->extensions['App\View\Helper']->i18n("已售");
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sold", [], "any", false, false, false, 45), "html", null, true);
        yield "+</div>
                                    <div class=\"fs-sm item-amount\" style=\"color: #ff5000;\">";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
        yield "<span
                                                style=\"color: #ff5000;font-size: 26px;\">";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 47)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "price", [], "any", false, false, false, 47), "html", null, true);
        yield "</span> ";
        yield $this->extensions['App\View\Helper']->i18n("起");
        yield "
                                    </div>
                                </div>
                            </div>
                            <form class=\"item-controls\" onsubmit=\"return false;\">
                                <table class=\"table\">
                                    <tbody>
                                    <tr>
                                        <td width=\"80\" class=\"sku-cate-td\"><span
                                                    class=\"cate-name\">";
        // line 56
        yield $this->extensions['App\View\Helper']->i18n("宝贝类型");
        yield ":</span></td>
                                        <td>
                                            <div class=\"sku-wrapper\">
                                                <input type=\"hidden\" value=\"";
        // line 59
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 59)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1[0] ?? null) : null), "id", [], "any", false, false, false, 59), "html", null, true);
        yield "\" name=\"sku_id\">
                                                ";
        // line 60
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 60));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["sku"]) {
            // line 61
            yield "                                                    <div class=\"sku-item-btn";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "id", [], "any", false, false, false, 61), "html", null, true);
            yield " sku-item   ";
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 61)) ? ("sku-current") : (""));
            yield "\"
                                                         data-price=\"";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "price", [], "any", false, false, false, 62), "html", null, true);
            yield "\"
                                                         data-stock=\"";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "stock", [], "any", false, false, false, 63)), "html", null, true);
            yield "\"
                                                         data-skuId=\"";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "id", [], "any", false, false, false, 64), "html", null, true);
            yield "\"
                                                         data-stock-available=\"";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "stock_available", [], "any", false, false, false, 65), "html", null, true);
            yield "\">
                                                        <span class=\"sku-icon\"><img src=\"";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "thumb_url", [], "any", false, false, false, 66), "html", null, true);
            yield "\"></span>
                                                        <span class=\"sku-name\">";
            // line 67
            yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, $context["sku"], "name", [], "any", false, false, false, 67));
            yield "</span>
                                                    </div>
                                                ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['sku'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 70
        yield "                                            </div>
                                        </td>
                                    </tr>
                                    ";
        // line 78
        yield "
                                    ";
        // line 79
        yield $this->extensions['App\View\Helper']->multiHook([$this->extensions['App\View\Helper']->usr(), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "supplier_id", [], "any", false, false, false, 79)], $this->extensions['App\View\Helper']->point("INDEX_ITEM_TRADE_FORM"), 1, ($context["item"] ?? null));
        yield "

                                    <tr class=\"sku-quantity\">
                                        <td class=\"sku-cate-td\"><span
                                                    class=\"cate-name\">";
        // line 83
        yield $this->extensions['App\View\Helper']->i18n("购买数量");
        yield ":</span></td>
                                        <td class=\"sku-quantity-wrapper\">
                                            <input type=\"number\" class=\"quantity-input\" name=\"quantity\"
                                                   value=\"";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_2 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 86)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2[0] ?? null) : null), "quantity_restriction", [], "any", false, false, false, 86), "min", [], "any", false, false, false, 86), "html", null, true);
        yield "\">
                                            ";
        // line 87
        if (CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_3 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 87)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3[0] ?? null) : null), "have_wholesale", [], "any", false, false, false, 87)) {
            // line 88
            yield "                                                <span class=\"sku-wholesale\">支持批发</span>
                                            ";
        }
        // line 90
        yield "                                            <span class=\"sku-stock ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->convertClass(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_4 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 90)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4[0] ?? null) : null), "stock_available", [], "any", false, false, false, 90), ["bg-lime-green", "bg-light-gray"]), "html", null, true);
        yield "\">";
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_5 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 90)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5[0] ?? null) : null), "stock", [], "any", false, false, false, 90));
        yield "</span>
                                        </td>
                                    </tr>

                                    </tbody>
                                </table>
                                <div class=\"shop-checkout-btn have-stock ";
        // line 96
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->convertClass(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_6 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 96)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6[0] ?? null) : null), "stock_available", [], "any", false, false, false, 96)), "html", null, true);
        yield "\">
                                    <button type=\"button\"
                                            class=\"checkout-btn btn-buy-now\">";
        // line 98
        yield $this->extensions['App\View\Helper']->loadIcon("icon-goumai");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("立即购买");
        yield "</button>
                                    <button type=\"button\"
                                            class=\"checkout-btn btn-add-cart\">";
        // line 100
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gouwuche1");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("加入购物车");
        yield "</button>
                                </div>

                                <div class=\"shop-checkout-btn no-stock ";
        // line 103
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->convertClass((CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_7 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 103)) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7[0] ?? null) : null), "stock_available", [], "any", false, false, false, 103) == false)), "html", null, true);
        yield "\">
                                    <button type=\"button\"
                                            class=\"checkout-btn btn-no-stock\">";
        // line 105
        yield $this->extensions['App\View\Helper']->loadIcon("icon-goumai");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("暂时无货");
        yield "</button>
                                    ";
        // line 106
        yield $this->extensions['App\View\Helper']->multiHook([$this->extensions['App\View\Helper']->usr(), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "supplier_id", [], "any", false, false, false, 106)], $this->extensions['App\View\Helper']->point("INDEX_ITEM_TRADE_BUTTON_AFTER"), 1, ($context["item"] ?? null));
        yield "
                                </div>

                            </form>
                            <!-- END Info -->
                        </div>
                    </div>
                    <!-- END Vitals -->

                    <!-- Extra Info Tabs -->
                    <div class=\"block block-rounded no-bg\">
                        <ul class=\"nav nav-tabs nav-tabs-alt align-items-center\" role=\"tablist\">
                            <li class=\"nav-item\">
                                <button type=\"button\" class=\"nav-link active\" id=\"ecom-product-info-tab\"
                                        data-bs-toggle=\"tab\" data-bs-target=\"#ecom-product-info\" role=\"tab\"
                                        aria-controls=\"ecom-product-reviews\"
                                        aria-selected=\"true\">";
        // line 122
        yield $this->extensions['App\View\Helper']->i18n("宝贝详情");
        yield "
                                </button>
                            </li>
                        </ul>
                        <div class=\"block-content tab-content\">
                            <!-- Info -->
                            <div class=\"tab-pane pull-x active\" id=\"ecom-product-info\" role=\"tabpanel\"
                                 aria-labelledby=\"ecom-product-info-tab\" tabindex=\"0\">
                                ";
        // line 130
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "attr", [], "any", false, false, false, 130)) > 0)) {
            // line 131
            yield "                                    <table class=\"table table-striped\">
                                        <tbody>
                                        ";
            // line 133
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "attr", [], "any", false, false, false, 133));
            foreach ($context['_seq'] as $context["_key"] => $context["attr"]) {
                // line 134
                yield "                                            <tr>
                                                <td width=\"25%\">";
                // line 135
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attr"], "name", [], "any", false, false, false, 135), "html", null, true);
                yield "</td>
                                                <td class=\"sku-attr-value\">";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attr"], "value", [], "any", false, false, false, 136), "html", null, true);
                yield "</td>
                                            </tr>
                                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['attr'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 139
            yield "                                        </tbody>
                                    </table>
                                ";
        }
        // line 142
        yield "                                <div class=\"introduce-content\">
                                    ";
        // line 143
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "source", [], "any", false, false, false, 143), "introduce", [], "any", false, false, false, 143));
        yield "
                                </div>
                            </div>
                            <!-- END Info -->


                        </div>
                    </div>
                    <!-- END Extra Info Tabs -->
                </div>
            </div>
            <!-- END Product -->
        </div>
    </div>
</div>
<!-- END Page Content -->
";
        // line 159
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/index/item.js");
        yield "
";
        // line 160
        yield $this->extensions['App\View\Helper']->multiHook([$this->extensions['App\View\Helper']->usr(), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "supplier_id", [], "any", false, false, false, 160)], $this->extensions['App\View\Helper']->point("INDEX_ITEM_BODY"), 1, ($context["item"] ?? null));
        yield "
";
        // line 161
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Index/Item.html";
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
        return array (  408 => 161,  404 => 160,  400 => 159,  381 => 143,  378 => 142,  373 => 139,  364 => 136,  360 => 135,  357 => 134,  353 => 133,  349 => 131,  347 => 130,  336 => 122,  317 => 106,  311 => 105,  306 => 103,  298 => 100,  291 => 98,  286 => 96,  274 => 90,  270 => 88,  268 => 87,  264 => 86,  258 => 83,  251 => 79,  248 => 78,  243 => 70,  226 => 67,  222 => 66,  218 => 65,  214 => 64,  210 => 63,  206 => 62,  199 => 61,  182 => 60,  178 => 59,  172 => 56,  158 => 47,  154 => 46,  148 => 45,  144 => 44,  133 => 35,  119 => 34,  111 => 31,  105 => 30,  100 => 29,  97 => 28,  80 => 27,  72 => 22,  51 => 4,  46 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Item.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Item.html");
    }
}
