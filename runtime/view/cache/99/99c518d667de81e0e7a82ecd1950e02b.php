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

/* Common/Header.html */
class __TwigTemplate_247c66806802e54ab0595c274850d9ca extends Template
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
        yield "<!doctype html>
<html lang=\"en\">
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width,initial-scale=1.0\">
    <title>";
        // line 6
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield " - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6)), "html", null, true);
        yield "</title>
    <link rel=\"icon\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 7), "html", null, true);
        yield "\">
    ";
        // line 8
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/admin/css/admin.min.css"], ["/assets/admin/css/codebase.min.css", "/assets/admin/css/admin.css", "/assets/common/js/layui/css/layui.css", "/assets/common/css/select2.min.css", "/assets/common/css/component.css", "/assets/common/css/toastr.min.css", "/assets/common/js/table/bootstrap-table.css", "/assets/common/js/layer/theme/default/layer.css"]);
        // line 19
        yield "

    ";
        // line 21
        yield $this->extensions['App\View\Helper']->loadJs("/assets/common/js/ready.js");
        yield "

    ";
        // line 23
        yield $this->extensions['App\View\Admin\Helper']->getAdminVar();
        yield "
</head>
<body style=\"background: url('";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "bg_image", [], "any", false, false, false, 25), "html", null, true);
        yield "') fixed no-repeat;background-size: cover;\">

<div class=\"loading\">
    <div class=\"dot-loader\">
        <div class=\"dot dot1\"></div>
        <div class=\"dot dot2\"></div>
        <div class=\"dot dot3\"></div>
        <div class=\"dot dot4\"></div>
    </div>
</div>


<!-- Page Container -->
<div id=\"page-container\"
     class=\"sidebar-o enable-page-overlay side-scroll page-header-modern main-content-boxed page-header-fixed\">
    ";
        // line 40
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Sidebar.html");
        yield "
    ";
        // line 41
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Top.html");
        yield "

    <!-- Main Container -->
    <main id=\"main-container\">
        <!-- Default Table Style -->
        <div class=\"content-heading\">";
        // line 46
        yield $this->extensions['App\View\Helper']->loadIcon("icon-wangzhanshezhi", "icon-14px");
        yield "  ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n(($context["title"] ?? null)), "html", null, true);
        yield "</div>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Common/Header.html";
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
        return array (  105 => 46,  97 => 41,  93 => 40,  75 => 25,  70 => 23,  65 => 21,  61 => 19,  59 => 8,  55 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Header.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Common/Header.html");
    }
}
