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

/* Auth/Footer.html */
class __TwigTemplate_910806939ff1e95d824231faed31cc14 extends Template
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
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/jquery.min.js", "/assets/common/js/toastr.min.js", "/assets/common/js/language.js", "/assets/admin/js/codebase.app.min.js", "/assets/common/js/layer/layer.js", "/assets/common/js/util.js", "/assets/common/js/message.js"]);
        // line 9
        yield "
";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(true), $this->extensions['App\View\Helper']->point("ADMIN_AUTH_FOOTER")), "html", null, true);
        yield "
</body>
</html>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Auth/Footer.html";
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
        return array (  47 => 10,  44 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Footer.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Auth/Footer.html");
    }
}
