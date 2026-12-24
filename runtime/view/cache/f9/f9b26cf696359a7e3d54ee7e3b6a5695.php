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

/* Plugin/Plugin.html */
class __TwigTemplate_026e0b4a457845e0469dc216b5d8f1ce extends Template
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
            <a type=\"button\" href=\"/admin/store\" class=\"btn btn-outline-success btn-sm wap-mb1\">";
        // line 6
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tianjia");
        yield "
                ";
        // line 7
        yield $this->extensions['App\View\Helper']->i18n("安装插件");
        yield "
            </a>

            <button type=\"button\" class=\"btn btn-outline-success btn-sm plugin-restarts ms-2 wap-mb1\">";
        // line 10
        yield $this->extensions['App\View\Helper']->loadIcon("icon-update");
        yield "
                ";
        // line 11
        yield $this->extensions['App\View\Helper']->i18n("重启插件");
        yield "
            </button>

            <button type=\"button\" class=\"btn btn-outline-primary btn-sm plugin-starts wap-mb1\">";
        // line 14
        yield $this->extensions['App\View\Helper']->loadIcon("icon-yunxingzhong");
        yield "
                ";
        // line 15
        yield $this->extensions['App\View\Helper']->i18n("启动插件");
        yield "
            </button>

            <button type=\"button\" class=\"btn btn-outline-danger btn-sm plugin-stops wap-mb1\">";
        // line 18
        yield $this->extensions['App\View\Helper']->loadIcon("icon-tingzhi2");
        yield "
                ";
        // line 19
        yield $this->extensions['App\View\Helper']->i18n("停止插件");
        yield "
            </button>

            ";
        // line 22
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "cli", [], "any", false, false, false, 22)) {
            // line 23
            yield "            <button type=\"button\" class=\"btn btn-outline-danger btn-sm plugin-restart wap-mb1\">";
            yield $this->extensions['App\View\Helper']->loadIcon("icon-restart");
            yield "
                ";
            // line 24
            yield $this->extensions['App\View\Helper']->i18n("强制同步插件");
            yield "
            </button>
            ";
        }
        // line 27
        yield "        </div>
        <div class=\"block-content pt-0\">
            <table id=\"plugin-table\"></table>
        </div>
    </div>
</div>


";
        // line 35
        yield $this->extensions['App\View\Helper']->ready("/assets/admin/controller/plugin/plugin.js");
        yield "
";
        // line 36
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Footer.html");
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Plugin/Plugin.html";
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
        return array (  117 => 36,  113 => 35,  103 => 27,  97 => 24,  92 => 23,  90 => 22,  84 => 19,  80 => 18,  74 => 15,  70 => 14,  64 => 11,  60 => 10,  54 => 7,  50 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Plugin/Plugin.html", "/www/wwwroot/mcy-shop-main/app/View/Admin/Plugin/Plugin.html");
    }
}
