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
class __TwigTemplate_823e26db8ce90721420adef9637bb48f extends Template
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
        yield "</div>

";
        // line 3
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/util.js", "/assets/common/js/jquery.min.js", "/assets/common/js/toastr.min.js", "/assets/common/js/language.js", "/assets/user/js/oneui.app.min.js", "/assets/user/js/visitor.js", "/assets/common/js/message.js", "/assets/common/js/layer/layer.js", "/assets/common/js/layui/layui.js"]);
        // line 13
        yield "


";
        // line 16
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_FOOTER"));
        yield "
</body>
</html>
";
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
        return array (  53 => 16,  48 => 13,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Footer.html", "/www/wwwroot/mcy-shop-main/app/View/User/Auth/Footer.html");
    }
}
