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
class __TwigTemplate_d7c5582e6286d627f60a4c4dd46e8cb3 extends Template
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
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6));
        yield "</title>
    <meta name=\"description\" content=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "description", [], "any", false, false, false, 7), "html", null, true);
        yield "\">
    <meta name=\"keywords\" content=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "keywords", [], "any", false, false, false, 8), "html", null, true);
        yield "\"/>
    <link href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 9), "html", null, true);
        yield "\" rel=\"icon\">

    ";
        // line 11
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/user/css/oneui.min.css", "/assets/common/js/layer/theme/default/layer.css", "/assets/common/css/toastr.min.css", "/assets/user/css/auth.css"]);
        // line 16
        yield "

    ";
        // line 18
        yield $this->extensions['App\View\Helper']->loadJs("/assets/common/js/ready.js");
        yield "

    ";
        // line 20
        yield $this->extensions['App\View\Helper']->setScriptVar(["language" => ($context["language"] ?? null), "DEBUG" => CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "debug", [], "any", false, false, false, 20)]);
        yield "

    ";
        // line 22
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_HEADER"));
        yield "
</head>

<body style=\"background: url('";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "bg_image", [], "any", false, false, false, 25), "html", null, true);
        yield "') fixed no-repeat;background-size: cover;\">
<div id=\"page-container\">";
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
        return array (  90 => 25,  84 => 22,  79 => 20,  74 => 18,  70 => 16,  68 => 11,  63 => 9,  59 => 8,  55 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Header.html", "/www/wwwroot/mcy-shop-main/app/View/User/Auth/Header.html");
    }
}
