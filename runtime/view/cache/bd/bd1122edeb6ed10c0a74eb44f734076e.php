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

/* Common/Footer.html */
class __TwigTemplate_9126f8c1512aa42211b6b81f41848155 extends Template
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
<!-- END Main Container -->

</div>
<!-- END Page Container -->


";
        // line 8
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/base.js", "/assets/admin/js/admin.js"], ["/assets/common/js/util/dict.js", "/assets/common/js/jquery.min.js", "/assets/common/js/toastr.min.js", "/assets/common/js/language.js", "/assets/common/js/util.js", "/assets/common/js/layer/layer.js", "/assets/common/js/jquery.pjax.min.js", "/assets/common/js/jquery.qrcode.min.js", "/assets/common/js/format.js", "/assets/common/js/message.js", "/assets/common/js/component.js", "/assets/common/js/layui/layui.js", "/assets/common/js/jquery.treegrid.min.js", "/assets/common/js/table/bootstrap-table.min.js", "/assets/common/js/table/bootstrap-table-treegrid.min.js", "/assets/common/js/component/form.js", "/assets/common/js/component/search.js", "/assets/common/js/component/xm-select.js", "/assets/common/js/component/tree.select.js", "/assets/common/js/component/authtree.js", "/assets/common/js/component/table.js", "/assets/common/js/component/select2.min.js", "/assets/common/js/cache.js", "/assets/common/js/editor/editor.js", "/assets/common/js/editor/code/code.js", "/assets/common/js/pjax.js", "/assets/common/js/component/decimal.js", "/assets/common/js/broadcast.js", "/assets/common/js/service/treasure.js", "/assets/common/fonts/base/iconfont.js", "/assets/admin/js/codebase.app.min.js", "/assets/admin/js/util/dict.js", "/assets/admin/js/common.js"]);
        // line 45
        yield "

";
        // line 47
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/global.js");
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
        return "Common/Footer.html";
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
        return array (  57 => 47,  53 => 45,  51 => 8,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Footer.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Common/Footer.html");
    }
}
