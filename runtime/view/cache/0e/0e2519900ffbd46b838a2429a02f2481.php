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

/* Auth/Login.html */
class __TwigTemplate_7f57ef363dff4b91d44299b7bab60b99 extends Template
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
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Auth/Header.html");
        yield "
<div id=\"page-container\" class=\"main-content-boxed\">
    <!-- Main Container -->
    <main id=\"main-container\">
        <!-- Page Content -->

        <div class=\"row mx-0 justify-content-center hero-static align-items-center\">
            <div class=\"col-xl-4\" style=\"width: 540px;\">
                <!-- Sign In Form -->
                <form id=\"login-form\">
                    <div class=\"block block-themed block-rounded block-fx-shadow\">
                        <div class=\"block-header bg-gd-dusk\">
                            <h3 class=\"block-title\">";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 13), "html", null, true);
        yield "</h3>
                        </div>
                        <div class=\"block-content\" id=\"form-input\">
                            <div class=\"form-floating mb-4\">
                                <input type=\"text\" class=\"form-control\" placeholder=\"Email\" id=\"login-email\"
                                       name=\"email\">
                                <label class=\"form-label\" for=\"login-email\">Email</label>
                            </div>
                            <div class=\"form-floating mb-4\">
                                <input type=\"password\" class=\"form-control\" id=\"login-password\" name=\"password\"
                                       placeholder=\"";
        // line 23
        yield $this->extensions['App\View\Helper']->i18n("请输入你的密码");
        yield "..\">
                                <label class=\"form-label\" for=\"login-password\">";
        // line 24
        yield $this->extensions['App\View\Helper']->i18n("密码");
        yield "</label>
                            </div>

                            <div class=\"row\" id=\"form-button\">
                                <div class=\"col-sm-6 d-sm-flex align-items-center push\">
                                    <a class=\"fs-sm fw-medium link-fx text-muted me-2 mb-1 d-inline-block\"
                                       href=\"javascript:layer.msg('网站根目录通过执行SSH命令重置密码：【mcy kit.reset 新密码】');\">
                                        ";
        // line 31
        yield $this->extensions['App\View\Helper']->i18n("忘记密码");
        yield "?
                                    </a>
                                </div>
                                <div class=\"col-sm-6 text-sm-end push\">
                                    <button type=\"button\" class=\"btn btn-lg btn-alt-primary fw-medium button-login\">
                                        ";
        // line 36
        yield $this->extensions['App\View\Helper']->i18n("登入");
        yield "
                                    </button>
                                </div>
                            </div>


                        </div>
                    </div>
                </form>
                <!-- END Sign In Form -->
            </div>
        </div>

        <!-- END Page Content -->
    </main>
    <!-- END Main Container -->
</div>
<!-- END Page Container -->

<script>

    window.onload = function () {
        \$('.button-login').click(function () {
            let data = util.arrayToObject(\$('#login-form').serializeArray());
            data.token = util.getClientToken();
            util.post(\"/admin\", data, res => {
                localStorage.setItem(\"manage_token\", data.token);
                window.location.href = util.getParam(\"goto\") !== null ? decodeURIComponent(util.getParam(\"goto\")) : \"/admin/dashboard\";
            });
        });

        \$(document).keydown(function (event) {
            if (event.key === 'Enter') {
                \$(\".button-login\").click();
            }
        });
    }
</script>

";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(true), $this->extensions['App\View\Helper']->point("ADMIN_AUTH_LOGIN_BODY")), "html", null, true);
        yield "
";
        // line 76
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Auth/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Auth/Login.html";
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
        return array (  138 => 76,  134 => 75,  92 => 36,  84 => 31,  74 => 24,  70 => 23,  57 => 13,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Login.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Auth/Login.html");
    }
}
