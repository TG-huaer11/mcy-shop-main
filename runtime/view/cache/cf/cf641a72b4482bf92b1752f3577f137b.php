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

/* Index/Footer.html */
class __TwigTemplate_b0d9cc76fa632881b060fc00f67e3f29 extends Template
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
        yield "</main>

<footer id=\"page-footer\" class=\"tgks-footer\">
    <div class=\"tgks-footer-inner\">
        <div>
            <a href=\"/\">";
        // line 6
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6));
        yield "</a> &copy; <span data-toggle=\"year-copy\"></span>
        </div>
        ";
        // line 8
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "icp", [], "any", false, false, false, 8) != "")) {
            // line 9
            yield "            <div><a href=\"https://beian.miit.gov.cn/\" target=\"_blank\" rel=\"noopener\">";
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "icp", [], "any", false, false, false, 9);
            yield "</a></div>
        ";
        }
        // line 11
        yield "    </div>
</footer>

<nav class=\"tgks-bottom-nav\" aria-label=\"底部导航\">
    <a href=\"/\"><i class=\"fa fa-home\"></i><span>首页</span></a>
    <a href=\"/search\"><i class=\"fa fa-list-alt\"></i><span>订单</span></a>
    <a href=\"/user/report/order\"><i class=\"fa fa-life-ring\"></i><span>售后</span></a>
    <a href=\"/user/personal\"><i class=\"fa fa-user\"></i><span>个人中心</span></a>
    <button type=\"button\" id=\"tgks-more-open\"><i class=\"fa fa-ellipsis-h\"></i><span>更多</span></button>
</nav>

<div class=\"tgks-more-mask\" id=\"tgks-more-mask\" hidden>
    <div class=\"tgks-more-sheet\" role=\"dialog\" aria-label=\"更多功能\">
        <div class=\"tgks-more-head\">
            <span>更多</span>
            <button type=\"button\" id=\"tgks-more-close\" aria-label=\"关闭\">×</button>
        </div>
        <div class=\"tgks-more-grid\">
            <a href=\"/user/trade/order\"><i class=\"fa fa-shopping-bag\"></i><span>已买到的宝贝</span></a>
            <a href=\"/user/recharge\"><i class=\"fa fa-money\"></i><span>余额充值</span></a>
            <a href=\"/user/bill\"><i class=\"fa fa-file-text-o\"></i><span>账单记录</span></a>
            <a href=\"/user/transfer\"><i class=\"fa fa-exchange\"></i><span>匿名转账</span></a>
            <a href=\"/user/withdraw\"><i class=\"fa fa-credit-card\"></i><span>法币兑换</span></a>
            <a href=\"/user/bank/card\"><i class=\"fa fa-university\"></i><span>收款方式</span></a>
            ";
        // line 35
        if (((array_key_exists("user", $context) && ($context["user"] ?? null)) && (null === CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 35)))) {
            // line 36
            yield "                <a href=\"/user/merchant/open\"><i class=\"fa fa-plus-circle\"></i><span>开通商家</span></a>
            ";
        }
        // line 38
        yield "            ";
        if ((array_key_exists("user", $context) && ($context["user"] ?? null))) {
            // line 39
            yield "                <a href=\"/user/logout\"><i class=\"fa fa-sign-out\"></i><span>退出登录</span></a>
            ";
        } else {
            // line 41
            yield "                <a href=\"/login?goto=/\"><i class=\"fa fa-sign-in\"></i><span>登录/注册</span></a>
            ";
        }
        // line 43
        yield "        </div>
    </div>
</div>
<script>
(function () {
    var mask = document.getElementById('tgks-more-mask');
    var open = document.getElementById('tgks-more-open');
    var close = document.getElementById('tgks-more-close');
    if (!mask || !open) return;
    function show() { mask.hidden = false; }
    function hide() { mask.hidden = true; }
    open.addEventListener('click', show);
    close && close.addEventListener('click', hide);
    mask.addEventListener('click', function (e) {
        if (e.target === mask) hide();
    });
})();
</script>
</div><!-- /#page-container -->

";
        // line 63
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/base.js", "/assets/user/js/index.js"], ["/assets/common/js/jquery.min.js", "/assets/common/js/toastr.min.js", "/assets/common/js/language.js", "/assets/common/js/util/dict.js", "/assets/common/js/util.js", "/assets/common/js/layer/layer.js", "/assets/common/js/jquery.pjax.min.js", "/assets/common/js/format.js", "/assets/common/js/message.js", "/assets/common/js/component.js", "/assets/common/js/layui/layui.js", "/assets/common/js/jquery.treegrid.min.js", "/assets/common/js/jquery.qrcode.min.js", "/assets/common/js/table/bootstrap-table.min.js", "/assets/common/js/table/bootstrap-table-treegrid.min.js", "/assets/common/js/component/form.js", "/assets/common/js/component/search.js", "/assets/common/js/component/xm-select.js", "/assets/common/js/component/tree.select.js", "/assets/common/js/component/authtree.js", "/assets/common/js/component/table.js", "/assets/common/js/component/select2.min.js", "/assets/common/js/cache.js", "/assets/common/js/editor/editor.js", "/assets/common/js/editor/code/code.js", "/assets/common/js/component/decimal.js", "/assets/common/js/broadcast.js", "/assets/common/js/service/treasure.js", "/assets/user/js/oneui.app.min.js", "/assets/user/js/widget.js", "/assets/user/js/visitor.js", "/assets/user/js/pay.js", "/assets/user/js/util/dict.js", "/assets/user/controller/index/global.js", "/assets/common/fonts/base/iconfont.js"]);
        // line 102
        yield "

";
        // line 104
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("INDEX_FOOTER"), 1);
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
        return "Index/Footer.html";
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
        return array (  133 => 104,  129 => 102,  127 => 63,  105 => 43,  101 => 41,  97 => 39,  94 => 38,  90 => 36,  88 => 35,  62 => 11,  56 => 9,  54 => 8,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Footer.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Footer.html");
    }
}
