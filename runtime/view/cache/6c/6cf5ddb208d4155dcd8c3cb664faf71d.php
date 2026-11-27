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

/* Common/Sidebar.html */
class __TwigTemplate_f79844e7d7793b6716ebe27b9d5a612d extends Template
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
        yield "<nav id=\"sidebar\">
    <!-- Sidebar Content -->
    <div class=\"sidebar-content\">
        <!-- Side Header -->
        <div class=\"content-header\">
            <!-- Logo -->
            <div>
              <span class=\"smini-visible fw-bold tracking-wide fs-lg\">
                c<span class=\"text-primary\">b</span>
              </span>
                <a class=\"fw-bold tracking-wide\" href=\"/admin/dashboard\">
                <span class=\"smini-hidden\">
                     <span class=\"shop-name\"><img src=\"";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 13), "html", null, true);
        yield "\" class=\"shop-logo\"> <span class=\"shop-title\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 13), "html", null, true);
        yield "</span></span>
                </span>
                </a>
            </div>
            <!-- END Logo -->

            <!-- Options -->
            <div>
                <!-- Close Sidebar, Visible only on mobile screens -->
                <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                <button type=\"button\" class=\"btn btn-sm btn-alt-danger d-lg-none\" data-toggle=\"layout\"
                        data-action=\"sidebar_close\">
                    <i class=\"fa fa-fw fa-times\"></i>
                </button>
                <!-- END Close Sidebar -->
            </div>
            <!-- END Options -->
        </div>
        <!-- END Side Header -->

        <!-- Sidebar Scrolling -->
        <div class=\"js-sidebar-scroll\">
            <!-- Side User -->
            <div class=\"content-side content-side-user px-0 py-0\">
                <!-- Visible only in mini mode -->
                <div class=\"smini-visible-block animated fadeIn px-3\">

                </div>
                <!-- END Visible only in mini mode -->

                <!-- Visible only in normal mode -->
                <div class=\"smini-hidden text-center mx-auto\">
                    <img class=\"img-avatar\" src=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 45), "html", null, true);
        yield "\" alt=\"\" onclick=\"window.open('/')\">
                    <ul class=\"list-inline mt-3 mb-0\">
                        <li class=\"list-inline-item\">
                            <span class=\"fs-sm fw-semibold text-dual\">";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "nickname", [], "any", false, false, false, 48), "html", null, true);
        yield "</span>
                        </li>
                        <li class=\"list-inline-item\">
                            <a class=\"link-fx text-dual\" href=\"javascript:location.href='/admin/personal/logout';\">
                                <i class=\"fa fa-sign-out-alt\"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- END Visible only in normal mode -->
            </div>
            <!-- END Side User -->

            <!-- Side Navigation -->
            <div class=\"content-side content-side-full\">
                <ul class=\"nav-main\">
                ";
        // line 64
        yield $this->extensions['App\View\Admin\Helper']->getMenus();
        yield "

                <div class=\"separator mx-1 my-4\"></div>

                <li class=\"nav-main-item \">
                    <span class=\"nav-main-link\">
                    <i class=\"nav-main-link-icon\">";
        // line 70
        yield $this->extensions['App\View\Helper']->loadIcon("icon-version", "icon-14px");
        yield "</i>
                    <span class=\"nav-main-link-name\" style=\"color: #63bfea;font-size: 14px;\">";
        // line 71
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "version", [], "any", false, false, false, 71), "html", null, true);
        yield "</span>
                        <span class=\"nav-main-link-badge badge rounded-pill latest-check bg-primary\">Check..</span>
                    </span>
                </li>

                </ul>
            </div>
            <!-- END Side Navigation -->
        </div>
        <!-- END Sidebar Scrolling -->
    </div>
    <!-- Sidebar Content -->
</nav>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Common/Sidebar.html";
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
        return array (  131 => 71,  127 => 70,  118 => 64,  99 => 48,  93 => 45,  56 => 13,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Sidebar.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Common/Sidebar.html");
    }
}
