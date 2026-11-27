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
class __TwigTemplate_7ef24fd97e2f3a11f890483c1d160254 extends Template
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
        yield "- ";
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6));
        yield "</title>
    <meta name=\"description\" content=\"";
        // line 7
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "description", [], "any", false, false, false, 7));
        yield "\">
    <meta name=\"keywords\" content=\"";
        // line 8
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "keywords", [], "any", false, false, false, 8));
        yield "\">
    <link rel=\"icon\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 9), "html", null, true);
        yield "\">

    ";
        // line 11
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/user/css/user.min.css"], ["/assets/user/css/oneui.min.css", "/assets/user/css/user.css", "/assets/common/js/layui/css/layui.css", "/assets/common/css/select2.min.css", "/assets/common/css/component.css", "/assets/common/css/toastr.min.css", "/assets/common/js/table/bootstrap-table.css", "/assets/common/js/layer/theme/default/layer.css"]);
        // line 22
        yield "

    ";
        // line 24
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/ready.js"]);
        yield "

    ";
        // line 26
        yield $this->extensions['App\View\User\Helper']->getUserVar();
        yield "

    ";
        // line 28
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_COMMON_HEADER"), 1);
        yield "

    <style>
        .tgks-hdr-avatar-wrap {
            position: relative;
            display: inline-block;
            width: 28px;
            height: 28px;
            flex-shrink: 0;
        }
        .tgks-hdr-avatar {
            width: 28px !important;
            height: 28px !important;
            object-fit: cover;
        }
        .tgks-hdr-level-badge {
            position: absolute;
            left: 50%;
            bottom: -9px;
            transform: translateX(-50%);
            max-width: 56px;
            padding: 0 5px;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.4;
            color: #fff;
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
            border-radius: 999px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-shadow: 0 1px 3px rgba(91, 33, 182, 0.4);
            pointer-events: none;
            z-index: 2;
        }
        #page-header-user-dropdown {
            overflow: visible;
        }
        #page-header .content-header {
            overflow: visible;
        }
    </style>
</head>

<body style=\"background: url('";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "bg_image", [], "any", false, false, false, 72), "html", null, true);
        yield "') fixed no-repeat;background-size: cover;\">
<!-- Page Container -->
<div id=\"page-container\" class=\"sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed\">
    <!-- Sidebar -->
    <nav id=\"sidebar\" aria-label=\"Main Navigation\">
        <!-- Side Header -->
        <div class=\"content-header\">
            <!-- Logo -->
            <a class=\"fw-semibold text-dual\" href=\"/\" target=\"_blank\">
                <span class=\"smini-visible\"><img src=\"";
        // line 81
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 81), "html", null, true);
        yield "\" class=\"shop-logo\"></span>
                <span class=\"shop-name smini-hidden\"><img src=\"";
        // line 82
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 82), "html", null, true);
        yield "\" class=\"shop-logo\"> <span
                            class=\"shop-title\">";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 83), "html", null, true);
        yield "</span></span>
            </a>
            <!-- END Logo -->

            <!-- Extra -->
            <div>
                <!-- Close Sidebar, Visible only on mobile screens -->
                <a class=\"d-lg-none btn btn-sm btn-alt-secondary ms-1\" data-toggle=\"layout\" data-action=\"sidebar_close\"
                   href=\"javascript:void(0)\">
                    <i class=\"fa fa-fw fa-times\"></i>
                </a>
                <!-- END Close Sidebar -->
            </div>
            <!-- END Extra -->
        </div>
        <!-- END Side Header -->

        ";
        // line 100
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Sidebar.html");
        yield "
    </nav>
    <!-- END Sidebar -->

    <!-- Header -->
    <header id=\"page-header\">
        <!-- Header Content -->
        <div class=\"content-header\">
            <!-- Left Section -->
            <div class=\"d-flex align-items-center\">
                <!-- Toggle Sidebar -->
                <button type=\"button\" class=\"btn btn-sm btn-alt-secondary me-2 d-lg-none\" data-toggle=\"layout\"
                        data-action=\"sidebar_toggle\">
                    <i class=\"fa fa-fw fa-bars\"></i>
                </button>
                <!-- END Toggle Sidebar -->

                <!-- Toggle Mini Sidebar -->
                <button type=\"button\" class=\"btn btn-sm btn-alt-secondary me-2 d-none d-lg-inline-block\"
                        data-toggle=\"layout\" data-action=\"sidebar_mini_toggle\">
                    <i class=\"fa fa-fw fa-ellipsis-v\"></i>
                </button>
                <!-- END Toggle Mini Sidebar -->

                ";
        // line 124
        if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 124), "is_merchant", [], "any", false, false, false, 124) == 1) || (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 124), "is_supplier", [], "any", false, false, false, 124) == 1))) {
            // line 125
            yield "                    <a class=\"btn btn-sm btn-success fw-bold store-button\" href=\"/user/store\">
                        <i class=\"fab fa-app-store\"></i> ";
            // line 126
            yield $this->extensions['App\View\Helper']->i18n("应用商店");
            yield "
                    </a>
                ";
        }
        // line 129
        yield "                <div class=\"store-user d-inline-block ms-2\"></div>
            </div>
            <!-- END Left Section -->

            <!-- Right Section -->
            <div class=\"d-flex align-items-center\">
                <!-- User Dropdown -->
                <div class=\"dropdown d-inline-block ms-2\">
                    <button type=\"button\" class=\"btn btn-sm btn-alt-secondary d-flex align-items-center\"
                            id=\"page-header-user-dropdown\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\"
                            aria-expanded=\"false\">
                        ";
        // line 141
        yield "                        <span class=\"tgks-hdr-avatar-wrap\">
                            <img class=\"rounded-circle tgks-hdr-avatar\"
                                 src=\"";
        // line 143
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 143), "icon", [], "any", true, true, false, 143) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 143), "icon", [], "any", false, false, false, 143))) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 143), "icon", [], "any", false, false, false, 143), "html", null, true);
        } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 143)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 143), "html", null, true);
        } else {
            yield "/favicon.ico";
        }
        yield "\"
                                 alt=\"Header Avatar\">
                            ";
        // line 145
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 145), "name", [], "any", true, true, false, 145) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 145), "name", [], "any", false, false, false, 145))) {
            // line 146
            yield "                                <span class=\"tgks-hdr-level-badge d-sm-none\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 146), "name", [], "any", false, false, false, 146), "html", null, true);
            yield "</span>
                            ";
        }
        // line 148
        yield "                        </span>
                        ";
        // line 150
        yield "                        <span class=\"d-none d-sm-inline-block ms-2\">
                            ";
        // line 151
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 151), "name", [], "any", true, true, false, 151) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 151), "name", [], "any", false, false, false, 151))) {
            // line 152
            yield "                                <a class=\"bg-primary-light text-white px-1 me-1\" href=\"/user/level\"
                                   style=\"cursor: pointer;\">";
            // line 153
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 153), "name", [], "any", false, false, false, 153), "html", null, true);
            yield "</a>
                            ";
        }
        // line 155
        yield "                            ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 155), "html", null, true);
        yield "
                        </span>
                        <i class=\"fa fa-fw fa-angle-down d-none d-sm-inline-block opacity-50 ms-1 mt-1\"></i>
                    </button>
                    <div class=\"dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0\"
                         aria-labelledby=\"page-header-user-dropdown\">
                        <div class=\"p-3 text-center bg-body-light border-bottom rounded-top\">
                            <img class=\"img-avatar img-avatar48 img-avatar-thumb\"
                                 src=\"";
        // line 163
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 163), "icon", [], "any", true, true, false, 163) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 163), "icon", [], "any", false, false, false, 163))) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 163), "icon", [], "any", false, false, false, 163), "html", null, true);
        } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 163)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 163), "html", null, true);
        } else {
            yield "/favicon.ico";
        }
        yield "\"
                                 alt=\"\">
                            <p class=\"mt-2 mb-0 fw-medium text-success\">";
        // line 165
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 165), "html", null, true);
        yield "</p>
                            ";
        // line 166
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 166), "name", [], "any", true, true, false, 166) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 166), "name", [], "any", false, false, false, 166))) {
            // line 167
            yield "                                <p class=\"mb-1\">
                                    <a class=\"bg-primary-light text-white px-1 fs-sm\" href=\"/user/level\">";
            // line 168
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 168), "name", [], "any", false, false, false, 168), "html", null, true);
            yield "</a>
                                </p>
                            ";
        }
        // line 171
        yield "
                            ";
        // line 172
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 172), "name", [], "any", false, false, false, 172))) {
            // line 173
            yield "                                <a class=\"mb-0 text-white fs-sm fw-medium bg-success px-1\" href=\"/user/merchant/open\"
                                   style=\"cursor:pointer;\">";
            // line 174
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 174), "name", [], "any", false, false, false, 174), "html", null, true);
            yield "</a>
                            ";
        }
        // line 176
        yield "                        </div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\"
                               href=\"/user/security/login/log\">
                                <span class=\"fs-sm fw-medium\">";
        // line 180
        yield $this->extensions['App\View\Helper']->loadIcon("icon-rizhi");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("登录日志");
        yield "</span>
                            </a>
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\"
                               href=\"/user/personal\">
                                <span class=\"fs-sm fw-medium\">";
        // line 184
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gerenshezhi");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("我的资料");
        yield "</span>
                            </a>
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\"
                               href=\"/user/security\">
                                <span class=\"fs-sm fw-medium\">";
        // line 188
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("安全中心");
        yield "</span>
                            </a>
                        </div>
                        <div role=\"separator\" class=\"dropdown-divider m-0\"></div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\"
                               href=\"javascript:window.location.href='/user/logout';\">
                                <span class=\"fs-sm fw-medium\">";
        // line 195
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
        <div id=\"page-header-loader\" class=\"overlay-header bg-body-extra-light\">
            <div class=\"content-header\">
                <div class=\"w-100 text-center\">
                    <i class=\"fa fa-fw fa-circle-notch fa-spin\"></i>
                </div>
            </div>
        </div>
        <!-- END Header Loader -->
    </header>
    <!-- END Header -->


    <!-- Main Container -->
    <main id=\"main-container\">";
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
        return array (  348 => 195,  336 => 188,  327 => 184,  318 => 180,  312 => 176,  307 => 174,  304 => 173,  302 => 172,  299 => 171,  293 => 168,  290 => 167,  288 => 166,  284 => 165,  273 => 163,  261 => 155,  256 => 153,  253 => 152,  251 => 151,  248 => 150,  245 => 148,  239 => 146,  237 => 145,  226 => 143,  222 => 141,  209 => 129,  203 => 126,  200 => 125,  198 => 124,  171 => 100,  151 => 83,  147 => 82,  143 => 81,  131 => 72,  84 => 28,  79 => 26,  74 => 24,  70 => 22,  68 => 11,  63 => 9,  59 => 8,  55 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Header.html", "/www/wwwroot/mcy-shop-main/app/View/User/Common/Header.html");
    }
}
