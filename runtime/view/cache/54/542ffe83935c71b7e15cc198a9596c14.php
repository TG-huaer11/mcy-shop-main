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

/* Shop/Category.html */
class __TwigTemplate_fcfe66f558faa2c88cbdd8a386ea140b extends Template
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
        <div class=\"block-header block-header-default\">
            <button type=\"button\" class=\"btn btn-outline-success btn-sm add-shop-category\">";
        // line 7
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("添加分类");
        yield "
            </button>
            <button type=\"button\" class=\"btn btn-outline-danger btn-sm del-shop-category\">";
        // line 9
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shanchu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("移除分类");
        yield "
            </button>
        </div>
        <div class=\"block-content pt-0\">
            <table id=\"shop-category-table\"></table>
        </div>
    </div>
</div>


";
        // line 19
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/shop/category.js");
        yield "
";
        // line 20
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Shop/Category.html";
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
        return array (  77 => 20,  73 => 19,  58 => 9,  51 => 7,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Shop/Category.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Shop/Category.html");
    }
}
