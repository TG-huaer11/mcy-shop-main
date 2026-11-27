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

/* Card.html */
class __TwigTemplate_6b137b759a7d0fa92b918008c3ea000e extends Template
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
    <div class=\"row mb-2\">

        <div class=\"col-md-6 col-xl-2 sense-boundary\">
            <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                    <div>
                        ";
        // line 11
        yield $this->extensions['App\View\Helper']->loadIcon("icon-xiaoxiong", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 14
        yield $this->extensions['App\View\Helper']->i18n("全部");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center card_count\">";
        // line 15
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
        // line 25
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 28
        yield $this->extensions['App\View\Helper']->i18n("在售");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center card_usable_count\">";
        // line 29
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
        // line 39
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan2", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 42
        yield $this->extensions['App\View\Helper']->i18n("已售");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center card_used_count\">";
        // line 43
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
        // line 53
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan1", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 56
        yield $this->extensions['App\View\Helper']->i18n("冻结");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center card_frozen_count\">";
        // line 57
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class=\"block block-rounded\">
        <div class=\"block-header\">
            <button type=\"button\" class=\"btn btn-outline-success btn-sm upload-card\">";
        // line 66
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " 上传卡密
            </button>
            <button type=\"button\" class=\"btn btn-outline-warning btn-sm frozen-card\">";
        // line 68
        yield $this->extensions['App\View\Helper']->loadIcon("icon-dongjie");
        yield " 冻结卡密
            </button>
            <button type=\"button\" class=\"btn btn-outline-warning btn-sm unfreeze-card\">";
        // line 70
        yield $this->extensions['App\View\Helper']->loadIcon("icon-jiedong");
        yield "
                解冻卡密
            </button>
            <button type=\"button\" class=\"btn btn-outline-danger btn-sm del-card\">";
        // line 73
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shanchu");
        yield "
                删除卡密(完全删除)
            </button>
            <button type=\"button\" class=\"btn btn-outline-primary btn-sm export-card\">";
        // line 76
        yield $this->extensions['App\View\Helper']->loadIcon("icon-wenjiandaochu");
        yield "
                导出卡密
            </button>
        </div>

        <div class=\"block-content pt-0\">
            <table id=\"repertory-virtual-card-table\"></table>
        </div>
    </div>
</div>


";
        // line 88
        yield $this->extensions['App\View\Helper']->ready("/app/Plugin/VirtualCardShip/Assets/Card.js?p=20241030");
        yield "
";
        // line 89
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Card.html";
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
        return array (  187 => 89,  183 => 88,  168 => 76,  162 => 73,  156 => 70,  151 => 68,  146 => 66,  134 => 57,  130 => 56,  124 => 53,  111 => 43,  107 => 42,  101 => 39,  88 => 29,  84 => 28,  78 => 25,  65 => 15,  61 => 14,  55 => 11,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Card.html", "/www/wwwroot/mcy-shop-main/app/Plugin/VirtualCardShip/View/Card.html");
    }
}
