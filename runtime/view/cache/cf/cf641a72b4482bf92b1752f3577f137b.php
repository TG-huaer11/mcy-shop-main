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
</div><!-- /#page-container -->

";
        // line 15
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/base.js", "/assets/user/js/index.js"], ["/assets/common/js/jquery.min.js", "/assets/common/js/toastr.min.js", "/assets/common/js/language.js", "/assets/common/js/util/dict.js", "/assets/common/js/util.js", "/assets/common/js/layer/layer.js", "/assets/common/js/jquery.pjax.min.js", "/assets/common/js/format.js", "/assets/common/js/message.js", "/assets/common/js/component.js", "/assets/common/js/layui/layui.js", "/assets/common/js/jquery.treegrid.min.js", "/assets/common/js/jquery.qrcode.min.js", "/assets/common/js/table/bootstrap-table.min.js", "/assets/common/js/table/bootstrap-table-treegrid.min.js", "/assets/common/js/component/form.js", "/assets/common/js/component/search.js", "/assets/common/js/component/xm-select.js", "/assets/common/js/component/tree.select.js", "/assets/common/js/component/authtree.js", "/assets/common/js/component/table.js", "/assets/common/js/component/select2.min.js", "/assets/common/js/cache.js", "/assets/common/js/editor/editor.js", "/assets/common/js/editor/code/code.js", "/assets/common/js/component/decimal.js", "/assets/common/js/broadcast.js", "/assets/common/js/service/treasure.js", "/assets/user/js/oneui.app.min.js", "/assets/user/js/widget.js", "/assets/user/js/visitor.js", "/assets/user/js/pay.js", "/assets/user/js/util/dict.js", "/assets/user/controller/index/global.js", "/assets/common/fonts/base/iconfont.js"]);
        // line 54
        yield "

";
        // line 56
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
        return array (  74 => 56,  70 => 54,  68 => 15,  62 => 11,  56 => 9,  54 => 8,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Footer.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Footer.html");
    }
}
