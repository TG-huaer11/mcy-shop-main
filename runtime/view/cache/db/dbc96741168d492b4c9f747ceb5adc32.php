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

/* Shop/Order.html */
class __TwigTemplate_6af005f01954f49499e4c93068e25651 extends Template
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
        yield $this->extensions['App\View\Helper']->i18n("订单数量");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center order-count \">";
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
        yield $this->extensions['App\View\Helper']->loadIcon("icon-icon-shourufenjie", "icon-40px");
        yield "
                    </div>
                    <div class=\"text-end\">
                        <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 27
        yield $this->extensions['App\View\Helper']->i18n("订单金额");
        yield "</div>
                        <div class=\"fs-3 fw-semibold text-center order-amount\">";
        // line 28
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class=\"block block-rounded\">
        <div class=\"block-content pt-0\">
            <table id=\"shop-order-table\"></table>
        </div>
    </div>
</div>


";
        // line 43
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/shop/order.js");
        yield "
";
        // line 44
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Shop/Order.html";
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
        return array (  109 => 44,  105 => 43,  87 => 28,  83 => 27,  77 => 24,  64 => 14,  60 => 13,  54 => 10,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Shop/Order.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Shop/Order.html");
    }
}
