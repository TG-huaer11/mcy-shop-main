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

/* Main/Dashboard.html */
class __TwigTemplate_549dc377ec00a055f895fd2919235435 extends Template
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

    <!-- Page Content -->
    <div class=\"content\">
        <div class=\"row items-push\">
            <div class=\"col-md-4\">
                <div class=\"block block-rounded h-100 mb-0\">
                    <div class=\"block-header block-header-default\">
                        <h4 class=\"block-title\" style=\"color: #f56b2e;\">";
        // line 9
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gonggao2");
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("官方公告"), "html", null, true);
        yield "</h4>
                    </div>

                    <div class=\"block-content store-notice\">

                    </div>
                </div>
            </div>
            <div class=\"col-md-8\">
                <div class=\"row\">
                    <div class=\"col-md-12 mb-3\">
                        <div class=\"block block-rounded h-100 mb-0\">
                            <div class=\"block-header block-header-default\">
                                <select class=\"form-select select-show-date\" style=\"width: 160px\">
                                    <option value=\"0\">";
        // line 23
        yield $this->extensions['App\View\Helper']->i18n("今日数据");
        yield "</option>
                                    <option value=\"1\">";
        // line 24
        yield $this->extensions['App\View\Helper']->i18n("昨日数据");
        yield "</option>
                                    <option value=\"2\">";
        // line 25
        yield $this->extensions['App\View\Helper']->i18n("本周数据");
        yield "</option>
                                    <option value=\"3\">";
        // line 26
        yield $this->extensions['App\View\Helper']->i18n("本月数据");
        yield "</option>
                                    <option value=\"4\">";
        // line 27
        yield $this->extensions['App\View\Helper']->i18n("上月数据");
        yield "</option>
                                    <option value=\"5\">";
        // line 28
        yield $this->extensions['App\View\Helper']->i18n("所有数据");
        yield "</option>
                                </select>
                            </div>

                            <div class=\"block-content\">
                                <div class=\"row\">
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 38
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shipment-amount", "icon-40px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 41
        yield $this->extensions['App\View\Helper']->i18n("出货额");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center shipment-amount\">";
        // line 42
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 51
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shipment-count", "icon-40px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 54
        yield $this->extensions['App\View\Helper']->i18n("出货数");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center shipment-count\">";
        // line 55
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 64
        yield $this->extensions['App\View\Helper']->loadIcon("icon-shipment-profit", "icon-40px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 67
        yield $this->extensions['App\View\Helper']->i18n("出货盈利");
        yield "(";
        yield $this->extensions['App\View\Helper']->i18n("平台");
        yield ")</div>
                                                    <div class=\"fs-3 fw-semibold text-center shipment-profit\">";
        // line 68
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 77
        yield $this->extensions['App\View\Helper']->loadIcon("icon-recharge-amount", "icon-40px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 80
        yield $this->extensions['App\View\Helper']->i18n("充值金额");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center recharge-amount\">";
        // line 81
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 90
        yield $this->extensions['App\View\Helper']->loadIcon("icon-recharge-count", "icon-40px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 93
        yield $this->extensions['App\View\Helper']->i18n("充值订单数");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center recharge-count\">";
        // line 94
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 103
        yield $this->extensions['App\View\Helper']->loadIcon("icon-pay-trade-amount", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 106
        yield $this->extensions['App\View\Helper']->i18n("在线支付");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center pay-trade-amount\">";
        // line 107
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 116
        yield $this->extensions['App\View\Helper']->loadIcon("icon-pay-balance-amount", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 119
        yield $this->extensions['App\View\Helper']->i18n("余额支付");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center pay-balance-amount\">";
        // line 120
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 129
        yield $this->extensions['App\View\Helper']->loadIcon("icon-pay-count", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 132
        yield $this->extensions['App\View\Helper']->i18n("支付订单数");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center pay-count\">";
        // line 133
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 142
        yield $this->extensions['App\View\Helper']->loadIcon("icon-user-register-count", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 145
        yield $this->extensions['App\View\Helper']->i18n("新用户");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center user-register-count\">";
        // line 146
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 155
        yield $this->extensions['App\View\Helper']->loadIcon("icon-user-active-count", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 158
        yield $this->extensions['App\View\Helper']->i18n("活跃用户");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center user-active-count\">";
        // line 159
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 168
        yield $this->extensions['App\View\Helper']->loadIcon("icon-user-new-merchant-count", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 171
        yield $this->extensions['App\View\Helper']->i18n("入驻商家");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center user-new-merchant-count\">";
        // line 172
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class=\"col-md-6 col-xl-3\">
                                        <a class=\"block block-shadow block-rounded block-link-shadow text-end\" href=\"javascript:void(0)\">
                                            <div class=\"block-content block-content-full d-flex justify-content-between align-items-center\">
                                                <div>
                                                    ";
        // line 181
        yield $this->extensions['App\View\Helper']->loadIcon("icon-withdraw-amount", "icon-38px");
        yield "
                                                </div>
                                                <div class=\"text-end\">
                                                    <div class=\"fs-sm text-uppercase text-muted mb-1\">";
        // line 184
        yield $this->extensions['App\View\Helper']->i18n("提现金额");
        yield "</div>
                                                    <div class=\"fs-3 fw-semibold text-center withdraw-amount\">";
        // line 185
        yield $this->extensions['App\View\Helper']->loadIcon("icon-loading", "icon-spin");
        yield "</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=\"col-md-12\">
                        <div class=\"block block-rounded h-100 mb-0\">
                            <div class=\"block-header block-header-default\">
                                <h4 class=\"block-title\" style=\"color: #eb9b15;\">";
        // line 197
        yield $this->extensions['App\View\Helper']->loadIcon("icon-dengdai1");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("正在付款");
        yield "</h4>
                            </div>

                            <div class=\"block-content pt-0\">
                                <table id=\"shop-progress-order-table\"></table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Page Content -->


";
        // line 212
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/main/dashboard.js");
        yield "
";
        // line 213
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Main/Dashboard.html";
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
        return array (  398 => 213,  394 => 212,  374 => 197,  359 => 185,  355 => 184,  349 => 181,  337 => 172,  333 => 171,  327 => 168,  315 => 159,  311 => 158,  305 => 155,  293 => 146,  289 => 145,  283 => 142,  271 => 133,  267 => 132,  261 => 129,  249 => 120,  245 => 119,  239 => 116,  227 => 107,  223 => 106,  217 => 103,  205 => 94,  201 => 93,  195 => 90,  183 => 81,  179 => 80,  173 => 77,  161 => 68,  155 => 67,  149 => 64,  137 => 55,  133 => 54,  127 => 51,  115 => 42,  111 => 41,  105 => 38,  92 => 28,  88 => 27,  84 => 26,  80 => 25,  76 => 24,  72 => 23,  53 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Main/Dashboard.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Main/Dashboard.html");
    }
}
