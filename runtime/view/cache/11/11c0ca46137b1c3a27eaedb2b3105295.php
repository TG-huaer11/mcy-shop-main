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

/* Auth/Register.html */
class __TwigTemplate_46f61b193e2fd1c1eaa090f62e2fcf74 extends Template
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
.tg-auth-header h3 {
  color: #475569 !important;
  font-size: 20px !important;
  font-weight: 600 !important;
  margin: 0 !important;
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
  display: block !important;
  width: 100% !important;
  height: 48px !important;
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
  box-shadow: 0 6px 16px rgba(99, 102, 241, 0.3) !important;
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
.tg-auth-body .btn-outline-primary {
  border-radius: 12px !important;
  height: 50px !important;
  border-color: #c7d2fe !important;
  color: #6366f1 !important;
  background: #fff !important;
}
.tg-auth-body .btn-outline-primary:hover {
  background: #eef2ff !important;
  border-color: #a5b4fc !important;
  color: #4f46e5 !important;
}
.tg-auth-body .form-check-label a { color: #6366f1 !important; }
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
}
</style>

<main id=\"main-container\">
    <div class=\"row mx-0 justify-content-center hero-static align-items-center\">
        <div class=\"col-xl-4\" style=\"width: 420px; max-width: 100%;\">
            <div class=\"content content-full overflow-hidden\">
                <form id=\"register-form\" method=\"POST\">
                    <div class=\"block block-themed block-rounded block-fx-shadow tg-auth-card\">
                        <div class=\"block-header tg-auth-header\">
                           <h3 class=\"block-title\">";
        // line 120
        yield $this->extensions['App\View\Helper']->i18n("创建账号");
        yield "</h3>
                        </div>
                        <div class=\"block-content tg-auth-body\">
                            <div class=\"form-floating mb-4\">
                                <input type=\"text\" class=\"form-control\" id=\"username\" name=\"username\" placeholder=\"";
        // line 124
        yield $this->extensions['App\View\Helper']->i18n("请输入登录会员名");
        yield "\">
                                <label class=\"form-label\" for=\"username\">";
        // line 125
        yield $this->extensions['App\View\Helper']->i18n("会员名");
        yield "</label>
                            </div>

                            ";
        // line 128
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["option"] ?? null), "email_register", [], "any", false, false, false, 128) == 1)) {
            // line 129
            yield "                                <div class=\"form-floating mb-4\">
                                    <input type=\"text\" class=\"form-control\" id=\"email\" name=\"email\" placeholder=\"";
            // line 130
            yield $this->extensions['App\View\Helper']->i18n("请输入邮箱");
            yield "\">
                                    <label class=\"form-label\" for=\"email\">";
            // line 131
            yield $this->extensions['App\View\Helper']->i18n("邮箱");
            yield "</label>
                                </div>
                                ";
            // line 133
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["option"] ?? null), "email_register_state", [], "any", false, false, false, 133) == 1)) {
                // line 134
                yield "                                    <div class=\"row mb-4\">
                                        <div class=\"col-sm-8 col-8\">
                                            <div class=\"form-floating\">
                                                <input type=\"text\" class=\"form-control\" id=\"email-code\" name=\"email_code\" placeholder=\"";
                // line 137
                yield $this->extensions['App\View\Helper']->i18n("邮箱验证码");
                yield "\">
                                                <label class=\"form-label\" for=\"email-code\">";
                // line 138
                yield $this->extensions['App\View\Helper']->i18n("邮箱验证码");
                yield "</label>
                                            </div>
                                        </div>
                                        <div class=\"col-sm-4 col-4\">
                                            <button type=\"button\" class=\"w-100 btn btn-outline-primary py-3 send-email-code\">
                                                ";
                // line 143
                yield $this->extensions['App\View\Helper']->i18n("发送验证码");
                yield "
                                            </button>
                                        </div>
                                    </div>
                                ";
            }
            // line 148
            yield "                            ";
        }
        // line 149
        yield "
                            <div class=\"form-floating mb-4\">
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\" placeholder=\"";
        // line 151
        yield $this->extensions['App\View\Helper']->i18n("请输入密码");
        yield "\">
                                <label class=\"form-label\" for=\"password\">";
        // line 152
        yield $this->extensions['App\View\Helper']->i18n("设置密码");
        yield "</label>
                            </div>
                            <div class=\"form-floating mb-4\">
                                <input type=\"password\" class=\"form-control\" id=\"re-password\" name=\"password_re\" placeholder=\"";
        // line 155
        yield $this->extensions['App\View\Helper']->i18n("请再次输入密码");
        yield "\">
                                <label class=\"form-label\" for=\"re-password\">";
        // line 156
        yield $this->extensions['App\View\Helper']->i18n("确认密码");
        yield "</label>
                            </div>

                            ";
        // line 159
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_REGISTER_FORM"));
        yield "

                            ";
        // line 161
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["option"] ?? null), "agreement_status", [], "any", false, false, false, 161) == 1)) {
            // line 162
            yield "                            <div class=\"mb-4\">
                                <div class=\"form-check\">
                                    <input class=\"form-check-input\" type=\"checkbox\" value=\"1\" id=\"terms\" name=\"terms\">
                                    <label class=\"form-check-label\" for=\"terms\">";
            // line 165
            yield $this->extensions['App\View\Helper']->i18n("我已阅读并同意");
            yield " <a href=\"/register/terms?type=0\" target=\"_blank\">";
            yield $this->extensions['App\View\Helper']->i18n("用户协议");
            yield "</a>、<a href=\"/register/terms?type=1\" target=\"_blank\">";
            yield $this->extensions['App\View\Helper']->i18n("隐私政策");
            yield "</a>、<a href=\"/register/terms?type=2\" target=\"_blank\">";
            yield $this->extensions['App\View\Helper']->i18n("商品服务协议");
            yield "</a></label>
                                </div>
                            </div>
                            ";
        }
        // line 169
        yield "
                            <div class=\"mb-4\">
                                <button type=\"button\" class=\"btn tg-auth-btn register-btn\">
                                    ";
        // line 172
        yield $this->extensions['App\View\Helper']->i18n("立即注册");
        yield "
                                </button>
                            </div>
                            ";
        // line 175
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_REGISTER_FORM_BUTTON"));
        yield "
                        </div>
                        <div class=\"block-content block-content-full tg-auth-footer\">
                            <a href=\"/login\"><i class=\"fa fa-arrow-left opacity-50 me-1\"></i> ";
        // line 178
        yield $this->extensions['App\View\Helper']->i18n("去登录");
        yield "</a>
                            <a href=\"/\">";
        // line 179
        yield $this->extensions['App\View\Helper']->i18n("回到首页");
        yield "</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

";
        // line 188
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/auth/register.js");
        yield "
";
        // line 189
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_AUTH_REGISTER_BODY"));
        yield "
";
        // line 190
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Auth/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Auth/Register.html";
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
        return array (  315 => 190,  311 => 189,  307 => 188,  295 => 179,  291 => 178,  285 => 175,  279 => 172,  274 => 169,  261 => 165,  256 => 162,  254 => 161,  249 => 159,  243 => 156,  239 => 155,  233 => 152,  229 => 151,  225 => 149,  222 => 148,  214 => 143,  206 => 138,  202 => 137,  197 => 134,  195 => 133,  190 => 131,  186 => 130,  183 => 129,  181 => 128,  175 => 125,  171 => 124,  164 => 120,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Auth/Register.html", "/www/wwwroot/mcy-shop-main/app/View/User/Auth/Register.html");
    }
}
