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

/* Repertory/Item.html */
class __TwigTemplate_39dcd451019462bd3a8b77e15c37f3db extends Template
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
        <!-- Row #1 -->
        <div class=\"col-md-6 col-xl-2 sense-boundary\">
            <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                    <div>
                        ";
        // line 10
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangpin", "icon-42px");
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
        // line 23
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangjia", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 26
        yield $this->extensions['App\View\Helper']->i18n("上架");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center shelves-have-count\">";
        // line 27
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
        // line 36
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangxiajia", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 39
        yield $this->extensions['App\View\Helper']->i18n("下架");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center shelves-not-count\">";
        // line 40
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
        // line 49
        yield $this->extensions['App\View\Helper']->loadIcon("icon-dingshi", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 52
        yield $this->extensions['App\View\Helper']->i18n("审核中");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center under-review-count\">";
        // line 53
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
        // line 62
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tupianweigui", "icon-42px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 65
        yield $this->extensions['App\View\Helper']->i18n("封禁");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center banned-count\">";
        // line 66
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>
        <!-- END Row #1 -->
    </div>

    <div class=\"block block-rounded\">
        <div class=\"block-header block-header-default\">
                <button type=\"button\" class=\"btn btn-outline-success btn-sm transfer-repertory-item wap-mb1\">";
        // line 76
        yield $this->extensions['App\View\Helper']->loadIcon("icon-daochu2");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("将货源接入至");
        yield " ";
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shuangyoujiantou");
        yield $this->extensions['App\View\Helper']->i18n("直营店");
        yield "</button>
                <button type=\"button\" class=\"btn btn-outline-success btn-sm add-repertory-item wap-mb1\">";
        // line 77
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("添加货源");
        yield "</button>
                <button type=\"button\" class=\"btn btn-outline-primary btn-sm item-up wap-mb1\">";
        // line 78
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("一键上架");
        yield "</button>
                <button type=\"button\" class=\"btn btn-outline-primary btn-sm item-down wap-mb1\">";
        // line 79
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shangxiajia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("一键下架");
        yield "</button>
                <button type=\"button\" class=\"btn btn-outline-success btn-sm item-local wap-mb1\">";
        // line 80
        yield $this->extensions['App\View\Helper']->loadIcon("icon-xiazai");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("一键本地化");
        yield "</button>
                <button type=\"button\" class=\"btn btn-outline-danger btn-sm del-repertory-item wap-mb1\">";
        // line 81
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shanchu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("移除货源");
        yield "</button>
        </div>
        <div class=\"block-content pt-0\">
            <table id=\"repertory-item-table\"></table>
        </div>
    </div>
</div>

";
        // line 89
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/repertory/item.js", ["hookItemPopup" => $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(true), $this->extensions['App\View\Helper']->point("ADMIN_REPERTORY_ITEM_POPUP"))]);
        yield "
";
        // line 90
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Repertory/Item.html";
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
        return array (  215 => 90,  211 => 89,  198 => 81,  192 => 80,  186 => 79,  180 => 78,  174 => 77,  165 => 76,  152 => 66,  148 => 65,  142 => 62,  130 => 53,  126 => 52,  120 => 49,  108 => 40,  104 => 39,  98 => 36,  86 => 27,  82 => 26,  76 => 23,  64 => 14,  60 => 13,  54 => 10,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Repertory/Item.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Repertory/Item.html");
    }
}
