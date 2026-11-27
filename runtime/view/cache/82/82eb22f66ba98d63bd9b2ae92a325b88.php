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

/* User/Personal.html */
class __TwigTemplate_5e996538776a5d6171191e26be2af9bb extends Template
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

<!-- Hero -->
<div class=\"bg-body-light\">
    <div class=\"content content-full\">
        <div class=\"d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2\">
            <div class=\"flex-grow-1\">
                <h1 class=\"h3 fw-bold mb-2\">
                    ";
        // line 9
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield "
                </h1>
                <h2 class=\"fs-base lh-base fw-medium text-muted mb-0\">
                    ";
        // line 12
        yield $this->extensions['App\View\Helper']->i18n("您的资料");
        yield "
                </h2>
            </div>
            <nav class=\"flex-shrink-0 mt-3 mt-sm-0 ms-sm-3\" aria-label=\"breadcrumb\">
                <ol class=\"breadcrumb breadcrumb-alt\">
                    <li class=\"breadcrumb-item\">
                        <a class=\"link-fx\" href=\"javascript:void(0)\">";
        // line 18
        yield $this->extensions['App\View\Helper']->i18n("个人中心");
        yield "</a>
                    </li>
                    <li class=\"breadcrumb-item\" aria-current=\"page\">
                        ";
        // line 21
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield "
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>


<!-- END Hero -->
<div class=\"content\">
    <div class=\"block block-rounded\">
        <div class=\"block-content\">

            <div class=\"row justify-content-center\">
                <div class=\"col-md-8 col-lg-6 col-xl-4 py-4\">
                    <!-- Header -->
                    <div class=\"text-center mb-5\">
                        <p class=\"mb-2\">
                            <img src=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 40), "html", null, true);
        yield "\" class=\"img-avatar\">
                        </p>
                        <h1 class=\"h4 mb-1 text-primary\">
                            ";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 43), "html", null, true);
        yield "
                        </h1>
                    </div>
                    <!-- END Header -->

                    <!-- Services -->
                    <ul class=\"list-group push\">
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 51
        yield $this->extensions['App\View\Helper']->i18n("当前等级");
        yield "
                            <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3\"> <p class=\"mb-2\">
                                    <span class=\"table-item table-item-cate\"
                                          style=\"background-color: #dcfcff !important;\"><img src=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 54), "icon", [], "any", false, false, false, 54), "html", null, true);
        yield "\"
                                                                                             class=\"table-item-icon\"><span
                                                class=\"table-item-name\">";
        // line 56
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 56), "name", [], "any", false, false, false, 56));
        yield "</span></span>
                                    </p> <p><a class=\"text-primary\"
                                               href=\"/user/level\">";
        // line 58
        yield $this->extensions['App\View\Helper']->i18n("查看所有等级");
        yield "</a></p></span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 61
        yield $this->extensions['App\View\Helper']->i18n("等级权益");
        yield "
                            <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill\">";
        // line 62
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 62), "privilege_content", [], "any", false, false, false, 62);
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 65
        yield $this->extensions['App\View\Helper']->i18n("邮箱");
        yield "
                            <span class=\"fs-sm d-inline-block py-1 px-3 rounded-pill\">";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "email", [], "any", false, false, false, 66), "html", null, true);
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 69
        yield $this->extensions['App\View\Helper']->i18n("API-ID");
        yield "
                            <span class=\"fs-sm d-inline-block py-1 px-3 rounded-pill bg-primary text-white\">";
        // line 70
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "id", [], "any", false, false, false, 70), "html", null, true);
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 73
        yield $this->extensions['App\View\Helper']->i18n("API密钥");
        yield "
                            <span class=\"fs-sm d-inline-block py-1 px-3 rounded-pill bg-primary text-white\">";
        // line 74
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "app_key", [], "any", false, false, false, 74), "html", null, true);
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 77
        yield $this->extensions['App\View\Helper']->i18n("积分");
        yield "
                            <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill bg-success-light text-success\">";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "integral", [], "any", false, false, false, 78), "html", null, true);
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 81
        yield $this->extensions['App\View\Helper']->i18n("商家权限");
        yield "
                            <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill\">";
        // line 82
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 82) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 82), "is_merchant", [], "any", false, false, false, 82) == 1))) ? ("<i class=\"fa fa-check fa-fw text-success\"></i>") : ((("<a class=\"text-primary\" href=\"/user/merchant/open\">" . $this->extensions['App\View\Helper']->i18n("去升级")) . "</a>")));
        yield "</span>
                        </li>
                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 85
        yield $this->extensions['App\View\Helper']->i18n("供货权限");
        yield "
                            <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill\">";
        // line 86
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 86) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 86), "is_supplier", [], "any", false, false, false, 86) == 1))) ? ("<i class=\"fa fa-check fa-fw text-success\"></i>") : ((("<a class=\"text-primary\" href=\"/user/merchant/open\">" . $this->extensions['App\View\Helper']->i18n("去升级")) . "</a>")));
        yield "</span>
                        </li>

                        ";
        // line 89
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 89) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 89), "is_supplier", [], "any", false, false, false, 89) == 1))) {
            // line 90
            yield "                            <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                                ";
            // line 91
            yield $this->extensions['App\View\Helper']->i18n("供货码");
            yield "
                                <span class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill bg-success-light text-success\">";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "api_code", [], "any", false, false, false, 92), "html", null, true);
            yield "</span>
                            </li>
                        ";
        }
        // line 95
        yield "

                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 98
        yield $this->extensions['App\View\Helper']->i18n("累计消费");
        yield "<span
                                    class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill text-gray-dark\">";
        // line 99
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['App\View\Helper']->currency() . CoreExtension::getAttribute($this->env, $this->source, ($context["lifetime"] ?? null), "total_consumption_amount", [], "any", false, false, false, 99)), "html", null, true);
        yield "</span>
                        </li>

                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 103
        yield $this->extensions['App\View\Helper']->i18n("累计充值");
        yield "<span
                                    class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill text-gray-dark\">";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['App\View\Helper']->currency() . CoreExtension::getAttribute($this->env, $this->source, ($context["lifetime"] ?? null), "total_recharge_amount", [], "any", false, false, false, 104)), "html", null, true);
        yield "</span>
                        </li>

                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 108
        yield $this->extensions['App\View\Helper']->i18n("累计推广人数");
        yield "<span
                                    class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill text-gray-dark\">";
        // line 109
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["lifetime"] ?? null), "total_referral_count", [], "any", false, false, false, 109), "html", null, true);
        yield "</span>
                        </li>

                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 113
        yield $this->extensions['App\View\Helper']->i18n("累计获利");
        yield "<span
                                    class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill text-gray-dark\">";
        // line 114
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['App\View\Helper']->currency() . CoreExtension::getAttribute($this->env, $this->source, ($context["lifetime"] ?? null), "total_profit_amount", [], "any", false, false, false, 114)), "html", null, true);
        yield "</span>
                        </li>

                        <li class=\"list-group-item d-flex justify-content-between align-items-center fw-medium\">
                            ";
        // line 118
        yield $this->extensions['App\View\Helper']->i18n("累计提现");
        yield "<span
                                    class=\"fs-sm fw-semibold d-inline-block py-1 px-3 rounded-pill text-gray-dark\">";
        // line 119
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($this->extensions['App\View\Helper']->currency() . CoreExtension::getAttribute($this->env, $this->source, ($context["lifetime"] ?? null), "total_withdraw_amount", [], "any", false, false, false, 119)), "html", null, true);
        yield "</span>
                        </li>
                    </ul>


                </div>
            </div>

        </div>
    </div>
</div>


";
        // line 132
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/user/recharge.js");
        yield "
";
        // line 133
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/Personal.html";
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
        return array (  293 => 133,  289 => 132,  273 => 119,  269 => 118,  262 => 114,  258 => 113,  251 => 109,  247 => 108,  240 => 104,  236 => 103,  229 => 99,  225 => 98,  220 => 95,  214 => 92,  210 => 91,  207 => 90,  205 => 89,  199 => 86,  195 => 85,  189 => 82,  185 => 81,  179 => 78,  175 => 77,  169 => 74,  165 => 73,  159 => 70,  155 => 69,  149 => 66,  145 => 65,  139 => 62,  135 => 61,  129 => 58,  124 => 56,  119 => 54,  113 => 51,  102 => 43,  96 => 40,  74 => 21,  68 => 18,  59 => 12,  53 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "User/Personal.html", "/www/wwwroot/mcy-shop-main/app/View/User/User/Personal.html");
    }
}
