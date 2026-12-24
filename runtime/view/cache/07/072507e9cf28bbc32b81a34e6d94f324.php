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

/* Store/Store.html */
class __TwigTemplate_98baadd40fd0e28acd03f2e03b2602a3 extends Template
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

<div class=\"content\">
    <div class=\"block block-rounded\">
        <div class=\"block-header block-header-default\">
            <button type=\"button\" class=\"btn btn-outline-primary btn-sm open-store-powers wap-mb1\">";
        // line 6
        yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdan4");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("我的订阅");
        yield "</button>
            <a href=\"/admin/plugin\" type=\"button\" class=\"btn btn-outline-primary btn-sm me-2 wap-mb1\">";
        // line 7
        yield $this->extensions['App\View\Helper']->loadIcon("icon-chajianhua");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("管理插件");
        yield "</a>
            <a href=\"/admin/store/trade\" class=\"btn btn-outline-success btn-sm me-2 wap-mb1\">";
        // line 8
        yield $this->extensions['App\View\Helper']->loadIcon("icon-mianxing-disanfangzhifu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("盈利中心");
        yield "</a>
            <button type=\"button\" class=\"btn btn-outline-success btn-sm open-store-group hide wap-mb1\">";
        // line 9
        yield $this->extensions['App\View\Helper']->loadIcon("icon-xinjianyonghuzu");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("升级个人版/专业版");
        yield "</button>
            <button type=\"button\" class=\"btn btn-outline-primary btn-sm gift-store-group hide wap-mb1\">";
        // line 10
        yield $this->extensions['App\View\Helper']->loadIcon("icon-zengsong");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("赠送朋友个人版/专业版");
        yield "</button>
            <button type=\"button\" class=\"btn btn-outline-success btn-sm auth-store-sub hide wap-mb1\">";
        // line 11
        yield $this->extensions['App\View\Helper']->loadIcon("icon-duliyumingdz");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("授权子站插件");
        yield "</button>
        </div>
        <div class=\"block-content pt-0\">
            <table id=\"store-table\"></table>
        </div>
    </div>
</div>


";
        // line 20
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/store/store.js");
        yield "
";
        // line 21
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Store/Store.html";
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
        return array (  98 => 21,  94 => 20,  80 => 11,  74 => 10,  68 => 9,  62 => 8,  56 => 7,  50 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Store/Store.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Store/Store.html");
    }
}
