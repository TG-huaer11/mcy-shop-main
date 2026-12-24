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
class __TwigTemplate_c38edf012d94fe22235998e1705ef7b9 extends Template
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

<style>
/* ===== 柔和风格 ===== */
body {
  min-height: 100vh !important;
  background: linear-gradient(160deg, #f0f4ff 0%, #e8eef8 50%, #f5f3ff 100%) !important;
  background-attachment: fixed !important;
}
#page-container, #main-container { min-height: 100vh; }
.hero-static {
  min-height: 100vh !important;
  padding: 24px 12px !important;
}
.tg-auth-card {
  background: #ffffff !important;
  border-radius: 18px !important;
  box-shadow: 0 8px 30px rgba(100, 116, 139, 0.12) !important;
  overflow: hidden !important;
  border: 1px solid #e8ecf4 !important;
}
.tg-auth-header {
  background: #f8fafc !important;
  padding: 22px 24px !important;
  text-align: center !important;
  border-bottom: 1px solid #eef1f6 !important;
}
.tg-auth-header h3,
.tg-auth-header a {
  color: #475569 !important;
  font-size: 20px !important;
  font-weight: 600 !important;
  margin: 0 !important;
  text-decoration: none !important;
}
.tg-auth-body {
  padding: 28px 24px 12px !important;
}
.tg-auth-body .form-floating { margin-bottom: 16px !important; }
.tg-auth-body .form-control {
  border-radius: 12px !important;
  border: 1.5px solid #e2e8f0 !important;
  height: 50px !important;
  font-size: 15px !important;
  background: #f8fafc !important;
  color: #334155 !important;
  transition: all .2s ease !important;
}
.tg-auth-body .form-control:focus {
  border-color: #a5b4fc !important;
  box-shadow: 0 0 0 3px rgba(165, 180, 252, 0.25) !important;
  background: #fff !important;
}
.tg-auth-body .form-floating > label { color: #94a3b8 !important; }
.tg-auth-btn {
  height: 46px !important;
  min-width: 110px !important;
  border: none !important;
  border-radius: 12px !important;
  background: #6366f1 !important;
  color: #fff !important;
  font-size: 15px !important;
  font-weight: 600 !important;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25) !important;
  transition: all .2s ease !important;
}
.tg-auth-btn:hover {
  background: #4f46e5 !important;
  color: #fff !important;
}
.tg-auth-footer {
  background: #f8fafc !important;
  padding: 16px 24px !important;
  display: flex !important;
  justify-content: space-between !important;
  align-items: center !important;
  border-top: 1px solid #eef1f6 !important;
}
.tg-auth-footer a {
  color: #94a3b8 !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  text-decoration: none !important;
}
.tg-auth-footer a:hover { color: #6366f1 !important; }
.tg-auth-body .form-check-input:checked {
  background-color: #6366f1 !important;
  border-color: #6366f1 !important;
}
@media (max-width: 576px) {
  .hero-static { padding: 16px 10px !important; }
  .tg-auth-body { padding: 22px 16px 8px !important; }
  .tg-auth-header { padding: 18px 16px !important; }
  .tg-auth-header h3 { font-size: 18px !important; }
  .tg-auth-footer { padding: 14px 16px !important; }
  .col-xl-4 { width: 100% !important; max-width: 100% !important; }
  .tg-auth-btn { width: 100% !important; margin-top: 8px; }
  .tg-auth-body .row > div { width: 100% !important; }
}
</style>

<main id=\"main-container\">
    <div class=\"row mx-0 justify-content-center hero-static align-items-center\">
        <div class=\"col-xl-4\" style=\"width: 420px; max-width: 100%;\">
            <div class=\"content content-full overflow-hidden\">
                <form id=\"login-form\" method=\"POST\">
                    <div class=\"block block-themed block-rounded block-fx-shadow tg-auth-card\">
                        <div class=\"block-header tg-auth-header\">
                            <a href=\"/\"><h3 class=\"block-title\">";
        // line 109
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 109));
        yield "</h3></a>
                        </div>
                        <div class=\"block-content tg-auth-body\">
                            <div class=\"form-floating mb-4\">
                                <input type=\"text\" class=\"form-control\" id=\"username\" name=\"username\"
                                       placeholder=\"";
        // line 114
        yield $this->extensions['App\View\Helper']->i18n("请输入会员名或邮箱");
        yield "\">
                                <label class=\"form-label\" for=\"username\">";
        // line 115
        yield $this->extensions['App\View\Helper']->i18n("会员名/邮箱");
        yield "</label>
                            </div>
                            <div class=\"form-floating mb-4\">
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\"
                                       placeholder=\"";
        // line 119
        yield $this->extensions['App\View\Helper']->i18n("密码");
        yield "\">
                                <label class=\"form-label\" for=\"password\">";
        // line 120
        yield $this->extensions['App\View\Helper']->i18n("密码");
        yield "</label>
                            </div>

                            ";
        // line 123
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_LOGIN_FORM"));
        yield "

                            <div class=\"row align-items-center mb-2\">
                                <div class=\"col-sm-6 d-sm-flex align-items-center push\">
                                    <div class=\"form-check\">
                                        <input class=\"form-check-input\" type=\"checkbox\" value=\"1\" id=\"remember\" name=\"remember\">
                                        <label class=\"form-check-label\" for=\"remember\">";
        // line 129
        yield $this->extensions['App\View\Helper']->i18n("记住我!");
        yield "</label>
                                    </div>
                                </div>
                                <div class=\"col-sm-6 text-sm-end push\">
                                    <button type=\"button\" class=\"btn tg-auth-btn login-btn\">
                                        ";
        // line 134
        yield $this->extensions['App\View\Helper']->i18n("登入");
        yield "
                                    </button>
                                </div>
                            </div>
                            ";
        // line 138
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_LOGIN_FORM_BUTTON"));
        yield "
                        </div>
                        <div class=\"block-content block-content-full tg-auth-footer\">
                            <a href=\"/register\"><i class=\"fa fa-plus opacity-50 me-1\"></i> ";
        // line 141
        yield $this->extensions['App\View\Helper']->i18n("注册账号");
        yield "</a>
                            ";
        // line 142
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["option"] ?? null), "email_reset_state", [], "any", false, false, false, 142) == 1)) {
            // line 143
            yield "                                <a href=\"/reset\">";
            yield $this->extensions['App\View\Helper']->i18n("忘记密码?");
            yield "</a>
                            ";
        }
        // line 145
        yield "                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

";
        // line 153
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/auth/login.js");
        yield "
";
        // line 154
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_LOGIN_BODY"));
        yield "
";
        // line 155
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
        return array (  242 => 155,  238 => 154,  234 => 153,  224 => 145,  218 => 143,  216 => 142,  212 => 141,  206 => 138,  199 => 134,  191 => 129,  182 => 123,  176 => 120,  172 => 119,  165 => 115,  161 => 114,  153 => 109,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Login.html", "/www/wwwroot/mcy-shop-main/app/View/User/Auth/Login.html");
    }
}
