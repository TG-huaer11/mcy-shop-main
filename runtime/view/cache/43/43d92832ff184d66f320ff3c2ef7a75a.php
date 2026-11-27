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

/* Common/Top.html */
class __TwigTemplate_f345f2aa91db8763289a7e6c3c657c5c extends Template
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
        yield "<header id=\"page-header\">
    <!-- Header Content -->
    <div class=\"content-header\">
        <!-- Left Section -->
        <div class=\"space-x-1\">
            <!-- Toggle Sidebar -->
            <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
            <button type=\"button\" class=\"btn btn-sm btn-alt-secondary\" data-toggle=\"layout\" data-action=\"sidebar_toggle\"> <i class=\"fa fa-fw fa-bars\"></i></button>
            <!-- END Toggle Sidebar -->


                <a class=\"btn btn-sm btn-success fw-bold store-button\" href=\"/admin/store\">
                   <i class=\"fab fa-app-store\"></i> ";
        // line 13
        yield $this->extensions['App\View\Helper']->i18n("应用商店");
        yield "
                </a>



                <button type=\"button\" class=\"btn btn-outline-primary btn-sm dropdown-toggle store-node-select hide\" id=\"dropdown-default-outline-primary\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\"></button>
                <div class=\"dropdown-menu fs-sm\" aria-labelledby=\"dropdown-default-outline-primary\" style=\"\">
                    <a class=\"dropdown-item store-node-0\" href=\"javascript:void(0)\">阿里云(全球节点)</a>
                    <a class=\"dropdown-item store-node-1\" href=\"javascript:void(0)\">CloudFlare(海外推荐)</a>
                    <a class=\"dropdown-item store-node-2\" href=\"javascript:void(0)\">腾讯云</a>
                </div>



            <div class=\"store-user d-inline-block\"></div>
        </div>


        <!-- END Left Section -->

        <!-- Right Section -->
        <div class=\"space-x-1\">
            <!-- User Dropdown -->
            <div class=\"dropdown d-inline-block\">
                <button type=\"button\" class=\"btn btn-sm btn-alt-secondary\" id=\"page-header-user-dropdown\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
                    <div class=\"d-flex align-items-center\">
                        <i class=\"fa fa-user d-sm-none\"></i>
                        <img class=\"d-none d-sm-inline-block  rounded-circle me-1\" src=\"";
        // line 40
        (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 40))) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 40), "html", null, true)) : (yield "/favicon.ico"));
        yield "\" alt=\"Header Avatar\" style=\"width: 21px;\">
                        <span class=\"d-none d-sm-inline-block fw-semibold\">";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "nickname", [], "any", false, false, false, 41), "html", null, true);
        yield "</span>
                        <i class=\"fa fa-angle-down opacity-50 ms-1\"></i>
                    </div>
                </button>
                <div class=\"dropdown-menu dropdown-menu-md dropdown-menu-end p-0\"
                     aria-labelledby=\"page-header-user-dropdown\">
                    <div class=\"px-2 py-3 bg-body-light rounded-top\">
                        <h5 class=\"h6 text-center mb-0\">
                            <img class=\"img-avatar img-avatar48 img-avatar-thumb\" src=\"";
        // line 49
        (( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 49))) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 49), "html", null, true)) : (yield "/favicon.ico"));
        yield "\" alt=\"\">
                            <p class=\"mt-2 mb-0 fw-medium text-success\">";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "nickname", [], "any", false, false, false, 50), "html", null, true);
        yield "</p>
                        </h5>
                    </div>
                    <div class=\"p-2\">


                        <a href=\"/admin/personal/login/log\" class=\"dropdown-item d-flex align-items-center justify-content-between space-x-1\" data-avatar=\"";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 56), "html", null, true);
        yield "\">
                            <span>";
        // line 57
        yield $this->extensions['App\View\Helper']->loadIcon("icon-rizhi");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("登录日志");
        yield "</span>
                        </a>

                        <a href=\"javascript:void(0);\" class=\"dropdown-item d-flex align-items-center justify-content-between space-x-1 password-edit\" data-avatar=\"";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["manage"] ?? null), "avatar", [], "any", false, false, false, 60), "html", null, true);
        yield "\">
                            <span>";
        // line 61
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("安全设置");
        yield "</span>
                        </a>

                        <div class=\"dropdown-divider\"></div>
                        <a class=\"dropdown-item d-flex align-items-center justify-content-between space-x-1\" href=\"javascript:location.href='/admin/personal/logout';\">
                            <span>";
        // line 66
        yield $this->extensions['App\View\Helper']->loadIcon("icon-logout");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("注销登录");
        yield "</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- END User Dropdown -->

        </div>
        <!-- END Right Section -->
    </div>
    <!-- END Header Content -->


    <!-- Header Loader -->

</header>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Common/Top.html";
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
        return array (  140 => 66,  130 => 61,  126 => 60,  118 => 57,  114 => 56,  105 => 50,  101 => 49,  90 => 41,  86 => 40,  56 => 13,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Top.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Common/Top.html");
    }
}
