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

/* Shop/Item.html */
class __TwigTemplate_25cc45b7bac570a268f183aba2950737 extends Template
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
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Header.html");
        yield "

<div class=\"content\">
    <div class=\"row mb-2 data-count\">

        <div class=\"col-md-6 col-xl-2 sense-boundary\">
            <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                    <div>
                        ";
        // line 10
        yield $this->extensions['App\View\Helper']->loadIcon("icon-xiaoxiong", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 13
        yield $this->extensions['App\View\Helper']->i18n("全部");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center item_count\">";
        // line 14
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>

        <div class=\"col-md-6 col-xl-2 sense-boundary\">
            <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                    <div>
                        ";
        // line 24
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 27
        yield $this->extensions['App\View\Helper']->i18n("在售");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center sold_count\">";
        // line 28
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>



        <div class=\"col-md-6 col-xl-2 sense-boundary\">
            <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                    <div>
                        ";
        // line 40
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan2", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 43
        yield $this->extensions['App\View\Helper']->i18n("已下架");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center not_sold_count\">";
        // line 44
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <div class=\"block block-rounded\">
        <div class=\"block-header block-header-default\">
            <a href=\"/admin/repertory/item\"><button type=\"button\" class=\"btn btn-outline-success btn-sm add-shop-item\">";
        // line 54
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("从仓库导入商品");
        yield "
                </button></a>
            <button type=\"button\" class=\"btn btn-outline-primary btn-sm control-item\">";
        // line 56
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangxiajia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("操作选中商品");
        yield "</button>
            <button type=\"button\" class=\"btn btn-outline-warning btn-sm adjust-price\">";
        // line 57
        yield $this->extensions['App\View\Helper']->loadIcon("icon-jiage");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("价格调控");
        yield "</button>
            <button type=\"button\" class=\"btn btn-outline-info btn-sm adjust-sold\">";
        // line 58
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shujuhuizong");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("改销量");
        yield "</button>
            <button type=\"button\" class=\"btn btn-outline-danger btn-sm del-shop-item\">";
        // line 59
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shanchu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("移除商品");
        yield "
            </button>

        </div>
        <div class=\"block-content pt-0\">
            <table id=\"shop-item-table\"></table>
        </div>
    </div>
</div>

";
        // line 69
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/shop/item.js?v=sold3");
        yield "
";
        // line 70
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Shop/Item.html";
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
        return array (  169 => 70,  165 => 69,  150 => 59,  144 => 58,  138 => 57,  132 => 56,  125 => 54,  112 => 44,  108 => 43,  102 => 40,  87 => 28,  83 => 27,  77 => 24,  64 => 14,  60 => 13,  54 => 10,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Shop/Item.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Shop/Item.html");
    }
}
