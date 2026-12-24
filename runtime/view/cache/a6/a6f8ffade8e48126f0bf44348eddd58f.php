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

/* Repertory/ItemMarkupTemplate.html */
class __TwigTemplate_b441f5ed829a013503ddc142409377a4 extends Template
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
            <button type=\"button\"
                    class=\"btn btn-outline-success btn-sm add-repertory-markup\">";
        // line 8
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("添加模板");
        yield "
            </button>
            <button type=\"button\"
                    class=\"btn btn-outline-danger btn-sm del-repertory-markup\">";
        // line 11
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shanchu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("移除模板");
        yield "
            </button>
        </div>
        <div class=\"block-content pt-0\">
            <table id=\"repertory-markup-table\"></table>
        </div>
    </div>
</div>


";
        // line 21
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/repertory/item.markup.template.js");
        yield "
";
        // line 22
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Repertory/ItemMarkupTemplate.html";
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
        return array (  79 => 22,  75 => 21,  60 => 11,  52 => 8,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Repertory/ItemMarkupTemplate.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Repertory/ItemMarkupTemplate.html");
    }
}
