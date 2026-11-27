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

/* User/User.html */
class __TwigTemplate_8713a2f621f87c13b6f575a39e78f2d8 extends Template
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
        yield $this->extensions['App\View\Helper']->loadIcon("icon-ic-dingdanshuliang", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 13
        yield $this->extensions['App\View\Helper']->i18n("用户数量");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center user-count\">";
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
        yield $this->extensions['App\View\Helper']->loadIcon("icon-icon-shourufenjie", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 26
        yield $this->extensions['App\View\Helper']->i18n("总余额");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center user-total-balance\">";
        // line 27
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class=\"block block-rounded\">
        <div class=\"block-header block-header-default\">
            <button type=\"button\" class=\"btn btn-outline-success btn-sm add-user\">";
        // line 36
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("添加会员");
        yield "
            </button>
        </div>
        <div class=\"block-content pt-0\">
            <table id=\"user-table\"></table>
        </div>
    </div>
</div>


";
        // line 46
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/user/user.js");
        yield "
";
        // line 47
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/User.html";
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
        return array (  117 => 47,  113 => 46,  98 => 36,  86 => 27,  82 => 26,  76 => 23,  64 => 14,  60 => 13,  54 => 10,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "User/User.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/User/User.html");
    }
}
