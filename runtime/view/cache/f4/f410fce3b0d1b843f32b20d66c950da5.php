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

/* Config/Config.html */
class __TwigTemplate_0a0a5ca858012d70cab85dde050a2ccf extends Template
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

";
        // line 3
        yield $this->extensions['App\View\Helper']->setScriptVar(["nginxConf" => ($context["nginxConf"] ?? null), "cli" => ($context["cli"] ?? null)]);
        yield "

<div class=\"content\">
    <div class=\"block block-rounded\">
        <div class=\"block-content\">
            <div class=\"row push\">

                ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["configs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["config"]) {
            // line 11
            yield "                    <div class=\"col-6 col-md-3 col-lg-3 col-xl-2 col-xxl-2 col-xxxl-1\">
                        <a class=\"block block-rounded text-center config-block ";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "key", [], "any", false, false, false, 12), "html", null, true);
            yield "-setting\"
                           href=\"javascript:void(0)\">
                            <div style=\"background: url('";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "bg_url", [], "any", false, false, false, 14), "html", null, true);
            yield "') center/cover !important; \"
                                 class=\"config-background\"></div>
                            <div class=\"block-content block-content-full bg-config ratio ratio-4x3\">
                                <div class=\"d-flex justify-content-center align-items-center\">
                                    <div>
                                        ";
            // line 19
            yield $this->extensions['App\View\Helper']->loadIcon(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "icon", [], "any", false, false, false, 19), "icon-44px");
            yield "
                                        <div class=\"fw-semibold mt-3 text-white config-title\">";
            // line 20
            yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "title", [], "any", false, false, false, 20));
            yield "</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['config'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        yield "            </div>
        </div>
    </div>
</div>

";
        // line 32
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/config/config.js");
        yield "
";
        // line 33
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Config/Config.html";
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
        return array (  105 => 33,  101 => 32,  94 => 27,  81 => 20,  77 => 19,  69 => 14,  64 => 12,  61 => 11,  57 => 10,  47 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Config/Config.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Config/Config.html");
    }
}
