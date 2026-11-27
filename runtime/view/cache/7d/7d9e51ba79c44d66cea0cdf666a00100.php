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

/* Shop/OrderSummary.html */
class __TwigTemplate_89197c8a93b3f2a4164537875fdb5e24 extends Template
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
    <div class=\"block block-rounded\">
        <div class=\"block-content pt-0\">
            <table id=\"user-order-summary-table\"></table>
        </div>
    </div>
</div>


";
        // line 13
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/shop/order.summary.js");
        yield "
";
        // line 14
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Shop/OrderSummary.html";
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
        return array (  61 => 14,  57 => 13,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Shop/OrderSummary.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Shop/OrderSummary.html");
    }
}
