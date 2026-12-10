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

/* Trade/Order.html */
class __TwigTemplate_54b91a780e1fcdd7494ad651f516740c extends Template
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

<style>
    .tg-order-page .block-content > form.table-search,
    .tg-order-page .block-content > .table-switch-state,
    .tg-order-page .block-content > div[class\$=\"-query\"],
    .tg-order-page .fixed-table-body form.table-search,
    .tg-order-page .fixed-table-body .table-switch-state,
    .tg-order-page .fixed-table-body div[class\$=\"-query\"],
    .tg-order-page .bootstrap-table .fixed-table-toolbar .search,
    .tg-order-page .fixed-table-header {
        display: none !important;
    }

    .tg-order-page .table-search {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 0 10px !important;
        padding: 0 !important;
        background: transparent !important;
    }
    .tg-order-page .table-search .layui-input-inline,
    .tg-order-page .table-search .layui-input-block {
        flex: 1 1 auto !important;
        width: auto !important;
        margin: 0 !important;
    }
    .tg-order-page .table-search input.layui-input {
        height: 36px !important;
        border-radius: 10px !important;
        border: 1px solid #e6e8ee !important;
        background: #f7f8fb !important;
        font-size: 13px !important;
    }
    .tg-order-page .table-search .query-button {
        height: 36px !important;
        line-height: 36px !important;
        padding: 0 14px !important;
        border-radius: 10px !important;
        border: none !important;
        background: #fff1f0 !important;
        color: #e25b4a !important;
    }

    .tg-order-page .table-switch-state {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
        margin: 0 0 12px !important;
    }
    .tg-order-page .table-switch-state button {
        height: 32px !important;
        line-height: 30px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        border-radius: 8px !important;
        border: 1px solid #e7e9ef !important;
        background: #f3f4f6 !important;
        color: #667085 !important;
        font-size: 12px !important;
        box-shadow: none !important;
    }
    .tg-order-page .table-switch-state button.active {
        background: #1f9d55 !important;
        border-color: #1f9d55 !important;
        color: #fff !important;
    }

    @media (max-width: 991.98px) {
        .tg-order-page .bootstrap-table,
        .tg-order-page .fixed-table-container,
        .tg-order-page .fixed-table-body,
        .tg-order-page .bootstrap-table table,
        .tg-order-page .bootstrap-table tbody {
            display: block !important;
            width: 100% !important;
            border: none !important;
            background: transparent !important;
            overflow: visible !important;
        }
        .tg-order-page .bootstrap-table thead {
            display: none !important;
        }
        .tg-order-page .bootstrap-table tbody tr {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                \"no status\"
                \"item item\"
                \"sku sku\"
                \"price qty\"
                \"time time\"
                \"treasure trade\";
            gap: 6px 12px;
            margin: 0 0 10px !important;
            padding: 12px !important;
            background: #fff !important;
            border: 1px solid #eceff3 !important;
            border-radius: 12px !important;
        }
        .tg-order-page .bootstrap-table tbody td {
            display: block !important;
            width: auto !important;
            max-width: 100% !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            font-size: 13px !important;
            white-space: normal !important;
        }
        .tg-order-page .bootstrap-table tbody td:nth-child(1) { grid-area: no; color: #98a2b3; font-size: 12px !important; }
        .tg-order-page .bootstrap-table tbody td:nth-child(2) { grid-area: item; color: #1d2939; font-size: 14px !important; font-weight: 650; }
        .tg-order-page .bootstrap-table tbody td:nth-child(3) { grid-area: sku; color: #667085; font-size: 12px !important; }
        .tg-order-page .bootstrap-table tbody td:nth-child(4) { grid-area: price; color: #e25b4a; font-weight: 700; }
        .tg-order-page .bootstrap-table tbody td:nth-child(5) { grid-area: qty; color: #98a2b3; text-align: right; }
        .tg-order-page .bootstrap-table tbody td:nth-child(5)::before { content: \"×\"; }
        .tg-order-page .bootstrap-table tbody td:nth-child(6) { grid-area: status; text-align: right; }
        .tg-order-page .bootstrap-table tbody td:nth-child(7) { grid-area: time; color: #98a2b3; font-size: 12px !important; }
        .tg-order-page .bootstrap-table tbody td:nth-child(8) { grid-area: treasure; }
        .tg-order-page .bootstrap-table tbody td:nth-child(9) { grid-area: trade; text-align: right; }
        .tg-order-page td.treasure .btn-title {
            display: inline !important;
            margin-left: 3px;
            font-size: 12px;
            color: #344054;
        }
        .tg-order-page td.treasure .no-btn {
            border: 1px solid #e7e9ef !important;
            background: #f7f8fb !important;
            border-radius: 8px !important;
            padding: 2px 8px !important;
        }
    }

    @media (min-width: 992px) {
        .tg-order-page .bootstrap-table table {
            display: table !important;
            width: 100% !important;
        }
        .tg-order-page .bootstrap-table thead {
            display: table-header-group !important;
        }
        .tg-order-page .bootstrap-table tbody {
            display: table-row-group !important;
        }
        .tg-order-page .bootstrap-table tr {
            display: table-row !important;
        }
        .tg-order-page .bootstrap-table th,
        .tg-order-page .bootstrap-table td {
            display: table-cell !important;
            vertical-align: middle !important;
            white-space: nowrap;
        }
        .tg-order-page .bootstrap-table td:nth-child(2),
        .tg-order-page .bootstrap-table td:nth-child(3) {
            white-space: normal;
            min-width: 160px;
        }
        .tg-order-page td.treasure .btn-title {
            display: none !important;
        }
    }
</style>

<div class=\"content tg-order-page\">
    <div class=\"block block-rounded\">
        <div class=\"block-content pt-0\">
            <table id=\"trade-order-table\"></table>
        </div>
    </div>
</div>

";
        // line 175
        yield $this->extensions['App\View\Helper']->ready("/assets/user/controller/trade/order.js?t=20261210b");
        yield "
";
        // line 176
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
        return "Trade/Order.html";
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
        return array (  223 => 176,  219 => 175,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Trade/Order.html", "/www/wwwroot/mcy-shop-main/app/View/User/Trade/Order.html");
    }
}
