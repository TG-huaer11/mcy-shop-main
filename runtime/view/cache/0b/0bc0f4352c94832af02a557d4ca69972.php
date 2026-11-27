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

/* Trade/Order.html */
class __TwigTemplate_54b91a780e1fcdd7494ad651f516740c extends Template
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
                    Purchased Products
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
        <div class=\"block-content pt-0\">
            <table id=\"trade-order-table\"></table>
        </div>
    </div>
</div>
<!-- END Page Content -->


";
        // line 41
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/trade/order.js");
        yield "
";
        // line 42
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Trade/Order.html";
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
        return array (  98 => 42,  94 => 41,  71 => 21,  65 => 18,  53 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Trade/Order.html", "/www/wwwroot/mcy-shop-main/app/View/User/Trade/Order.html");
    }
}
