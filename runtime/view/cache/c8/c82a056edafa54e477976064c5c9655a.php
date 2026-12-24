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

/* Report/Order.html */
class __TwigTemplate_34fa4f67d9a958b0a3113025f9eeb249 extends Template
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

<!-- Hero -->
<div class=\"bg-body-light\">
    <div class=\"content content-full\">
        <div class=\"d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2\">
            <div class=\"flex-grow-1\">
                <h1 class=\"h3 fw-bold mb-2\">
                    ";
        // line 9
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield "
                </h1>
                <h2 class=\"fs-base lh-base fw-medium text-muted mb-0\">
                    After-sales
                </h2>
            </div>
            <nav class=\"flex-shrink-0 mt-3 mt-sm-0 ms-sm-3\" aria-label=\"breadcrumb\">
                <ol class=\"breadcrumb breadcrumb-alt\">
                    <li class=\"breadcrumb-item\">
                        <a class=\"link-fx\" href=\"/\" target=\"_blank\">";
        // line 18
        yield $this->extensions['App\View\Helper']->i18n("我的购物");
        yield "</a>
                    </li>
                    <li class=\"breadcrumb-item\" aria-current=\"page\">
                        ";
        // line 21
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield "
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- END Hero -->

<!-- Page Content -->
<div class=\"content\">
    <div class=\"block block-rounded\">
        <div class=\"block-header block-header-default\">
            <select class=\"form-select report-voice-broadcast\" style=\"width: 180px;\">
                <option value=\"\">";
        // line 35
        yield $this->extensions['App\View\Helper']->i18n("语音包");
        yield "：";
        yield $this->extensions['App\View\Helper']->i18n("关闭");
        yield "</option>
                <option value=\"taffy\">";
        // line 36
        yield $this->extensions['App\View\Helper']->i18n("永雏塔菲");
        yield "</option>
            </select>
        </div>

        <div class=\"block-content pt-0\">
            <div class=\"report-lookup\">
                <input type=\"text\" id=\"report-trade-no\" class=\"form-control\" placeholder=\"输入订单号，查询或申请售后\">
                <button type=\"button\" class=\"btn btn-primary\" id=\"report-lookup-btn\">查询订单</button>
            </div>
            <table id=\"report-order-table\"></table>
        </div>
    </div>
</div>
<!-- END Page Content -->


<style>
    .report-lookup {
        display: flex;
        gap: 8px;
        align-items: center;
        margin: 0 0 12px;
        max-width: 520px;
    }
    .report-lookup .form-control {
        height: 38px;
        border-radius: 10px;
    }
    .report-lookup .btn {
        height: 38px;
        border-radius: 10px;
        white-space: nowrap;
    }
</style>

";
        // line 71
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/report/order.js?t=20261216");
        yield "
";
        // line 72
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Report/Order.html";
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
        return array (  136 => 72,  132 => 71,  94 => 36,  88 => 35,  71 => 21,  65 => 18,  53 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Report/Order.html", "/www/wwwroot/mcy-shop-main/app/View/User/Report/Order.html");
    }
}
