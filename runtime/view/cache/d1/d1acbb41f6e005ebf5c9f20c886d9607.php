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

/* Auth/Header.html */
class __TwigTemplate_7f1c678ecfd1a34ff8703269e99ee684 extends Template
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
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6), "html", null, true);
        yield "</title>
    <link rel=\"icon\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 7), "html", null, true);
        yield "\">
    ";
        // line 8
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/admin/css/codebase.min.css", "/assets/common/css/toastr.min.css", "/assets/common/js/layer/theme/default/layer.css"]);
        yield "

    ";
        // line 10
        yield $this->extensions['App\View\Helper']->loadJs("/assets/common/js/ready.js");
        yield "

    ";
        // line 12
        yield $this->extensions['App\View\Helper']->setScriptVar(["language" => ($context["language"] ?? null), "DEBUG" => CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "debug", [], "any", false, false, false, 12)]);
        yield "

    ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(true), $this->extensions['App\View\Helper']->point("ADMIN_AUTH_HEADER")), "html", null, true);
        yield "
</head>
<body style=\"background: url('";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "bg_image", [], "any", false, false, false, 16), "html", null, true);
        yield "') fixed no-repeat;background-size: cover;\">";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Auth/Header.html";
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
        return array (  79 => 16,  74 => 14,  69 => 12,  64 => 10,  59 => 8,  55 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Header.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Auth/Header.html");
    }
}
