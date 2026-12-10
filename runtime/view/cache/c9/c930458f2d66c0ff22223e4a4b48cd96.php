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

/* Common/Header.html */
class __TwigTemplate_7ef24fd97e2f3a11f890483c1d160254 extends Template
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
        yield "<!doctype html>
<html lang=\"en\">
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width,initial-scale=1.0\">
    <title>";
        // line 6
        yield $this->extensions['App\View\Helper']->i18n(($context["title"] ?? null));
        yield "- ";
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6));
        yield "</title>
    <meta name=\"description\" content=\"";
        // line 7
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "description", [], "any", false, false, false, 7));
        yield "\">
    <meta name=\"keywords\" content=\"";
        // line 8
        yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "keywords", [], "any", false, false, false, 8));
        yield "\">
    <link rel=\"icon\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 9), "html", null, true);
        yield "\">

    ";
        // line 11
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/user/css/user.min.css"], ["/assets/user/css/oneui.min.css", "/assets/user/css/user.css", "/assets/common/js/layui/css/layui.css", "/assets/common/css/select2.min.css", "/assets/common/css/component.css", "/assets/common/css/toastr.min.css", "/assets/common/js/table/bootstrap-table.css", "/assets/common/js/layer/theme/default/layer.css"]);
        // line 22
        yield "

    ";
        // line 24
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/ready.js"]);
        yield "

    ";
        // line 26
        yield $this->extensions['App\View\User\Helper']->getUserVar();
        yield "

    ";
        // line 28
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("USER_COMMON_HEADER"), 1);
        yield "

    <style>
        /* 头像容器 */
        .tgks-hdr-avatar-wrap {
            position: relative;
            display: inline-block;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            margin-bottom: 2px;
        }
        .tgks-hdr-avatar {
            width: 30px !important;
            height: 30px !important;
            object-fit: cover;
            border-radius: 50% !important;
            border: 2px solid #e0e7ff;
        }

        /* 头像下方的等级名字 - 完整显示 */
        .tgks-hdr-level-badge {
            position: absolute;
            left: 50%;
            bottom: -9px;
            transform: translateX(-50%);
            max-width: none !important;
            width: max-content !important;
            padding: 1px 6px;
            font-size: 10px;
            font-weight: 500;
            line-height: 1.3;
            color: #fff;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 999px;
            white-space: nowrap !important;
            overflow: visible !important;
            text-overflow: clip !important;
            box-shadow: 0 1px 4px rgba(99, 102, 241, 0.3);
            pointer-events: none;
            z-index: 10;
        }

        /* 余额标签 */
        .tgks-balance {
            display: inline-flex;
            align-items: center;
            background: #ecfdf5;
            color: #047857;
            font-size: 12px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            margin-right: 6px;
            white-space: nowrap;
            border: 1px solid #a7f3d0;
        }

        .tgks-username {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            max-width: 90px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    <style id=\"tgks-user-light\">
        #page-container, #main-container, body, .bg-body, .bg-body-light {
            background: #f3f5fa !important;
        }
        #sidebar, #sidebar .content-side, #sidebar .js-sidebar-scroll, #sidebar .content-header {
            background: #ffffff !important;
            color: #374151 !important;
        }
        #sidebar .nav-main-heading { color: #6b7280 !important; }
        #sidebar .nav-main-link, #sidebar .nav-main-link-name { color: #374151 !important; }
        #sidebar .nav-main-link:hover, #sidebar .nav-main-link.active {
            background: rgba(99,102,241,.12) !important;
            color: #4f46e5 !important;
        }
        .block.block-rounded, .block {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 4px 20px rgba(15,23,42,.05) !important;
        }
        #page-header {
            background: rgba(255,255,255,.96) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e5e7eb !important;
        }
    </style>

    <style id=\"tgks-layout-final\">
        /* 取消默认左侧空白 */
        #page-container.sidebar-o,
        #page-container.sidebar-o.page-header-fixed,
        #page-container {
            padding-left: 0 !important;
        }
        #main-container {
            max-width: none !important;
            padding-left: 0 !important;
        }
        #main-container .content, .content {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 12px 12px 20px 8px !important;
            box-sizing: border-box !important;
        }
        .content > .block.block-rounded, .block.block-rounded {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            border-radius: 12px !important;
        }
        .block-content {
            padding: 10px 12px !important;
            overflow-x: auto !important;
        }
        .bootstrap-table td, .bootstrap-table th {
            white-space: normal !important;
            word-break: break-word !important;
            vertical-align: middle !important;
            padding: 8px 6px !important;
            font-size: 12.5px !important;
        }

        /* 电脑端侧边栏 */
        @media (min-width: 992px) {
            #sidebar {
                position: fixed !important;
                width: 140px !important;
                left: 8px !important;
                top: 8px !important;
                bottom: 8px !important;
                height: auto !important;
                border: 1px solid #d0d5dd !important;
                border-radius: 12px !important;
                background: #ffffff !important;
                overflow-x: hidden !important;
                overflow-y: auto !important;
                z-index: 1030 !important;
                transform: none !important;
            }
            #main-container, #page-header {
                margin-left: 156px !important;
            }
            .tgks-hdr-level-badge {
                display: block !important;
                font-size: 10px !important;
                bottom: -10px !important;
                padding: 1px 7px !important;
            }
            .tgks-hdr-avatar-wrap {
                margin-bottom: 8px !important;
            }
        }

        /* 手机端：彻底取消侧边栏，全部功能归到底部导航 */
        @media (max-width: 991.98px) {
            #sidebar {
                display: none !important;
            }
            #main-container, #page-header {
                margin-left: 0 !important;
            }
            .content {
                padding: 12px 12px 80px 12px !important;
            }

            /* 底部导航 */
            .mobile-bottom-nav {
                display: flex !important;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                height: 60px;
                background: #ffffff;
                border-top: 1px solid #e5e7eb;
                z-index: 1040;
                box-shadow: 0 -2px 16px rgba(0,0,0,0.08);
                padding-bottom: env(safe-area-inset-bottom);
            }
            .mobile-bottom-nav a,
            .mobile-bottom-nav button {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 11px;
                color: #6b7280;
                text-decoration: none;
                background: none;
                border: none;
                gap: 3px;
                padding: 0;
            }
            .mobile-bottom-nav a.active,
            .mobile-bottom-nav a:hover,
            .mobile-bottom-nav button:hover {
                color: #10b981;
            }
            .mobile-bottom-nav i {
                font-size: 20px;
            }

            /* 更多菜单底部弹层 */
            .mobile-more-sheet {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                max-height: 75vh;
                background: #fff;
                border-radius: 16px 16px 0 0;
                z-index: 1050;
                transform: translateY(100%);
                transition: transform 0.3s ease;
                box-shadow: 0 -8px 32px rgba(0,0,0,0.15);
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            .mobile-more-sheet.show {
                transform: translateY(0);
            }
            .mobile-more-sheet-header {
                padding: 14px 16px;
                border-bottom: 1px solid #eee;
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-weight: 600;
            }
            .mobile-more-sheet-body {
                overflow-y: auto;
                padding: 8px 0 20px;
                flex: 1;
            }
            .mobile-more-sheet-body .nav-main {
                padding: 0 8px;
            }
            .mobile-more-sheet-body .nav-main-link {
                padding: 12px 14px !important;
                font-size: 15px !important;
            }
            .mobile-more-sheet-body .nav-main-item {
                list-style: none;
            }
            .mobile-more-sheet-body .nav-main-link {
                display: flex !important;
                align-items: center;
                color: #374151 !important;
                text-decoration: none;
            }
            .mobile-more-sheet-body .nav-main-heading {
                font-size: 13px;
                color: #6b7280;
                padding: 12px 14px 4px;
                font-weight: 600;
            }
            .mobile-more-sheet-body .nav-main-link-icon {
                margin-right: 10px;
                font-size: 16px;
            }

            .mobile-more-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1045;
                display: none;
            }
            .mobile-more-backdrop.show {
                display: block;
            }

            /* 用户信息紧凑 */
            .tgks-hdr-avatar-wrap {
                width: 32px !important;
                height: 32px !important;
                margin-bottom: 10px !important;
            }
            .tgks-hdr-level-badge {
                display: block !important;
                font-size: 9px !important;
                padding: 1px 5px !important;
                bottom: -8px !important;
                white-space: nowrap !important;
            }
            .tgks-username { font-size: 13px !important; max-width: 100px !important; }
            .tgks-balance { font-size: 11px !important; }

            
            /* 彻底隐藏顶部 Hero 标题栏，消除大片空白 */
            .bg-body-light,
            .content-full,
            .bg-body-light .content {
                display: none !important;
                height: 0 !important;
                min-height: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: hidden !important;
            }
            #page-header {
                min-height: 48px !important;
            }
            .content {
                padding-top: 8px !important;
            }

            /* 订单表格优化 */
            .bootstrap-table td, .bootstrap-table th {
                font-size: 12px !important;
                padding: 6px 4px !important;
            }
        }
        @media (min-width: 992px) {
            .mobile-bottom-nav,
            .mobile-more-sheet,
            .mobile-more-backdrop {
                display: none !important;
            }
        }
        @media (min-width: 992px) {
            #mobile-menu-toggle,
            .mobile-bottom-nav {
                display: none !important;
            }
        }

        /* 去除会员信息背景颜色 */
        #page-header-user-dropdown {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        #page-header-user-dropdown:hover,
        #page-header-user-dropdown:focus,
        #page-header-user-dropdown:active {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* 应用商店按钮 */
        .store-button {
            background: #ffffff !important;
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
            padding: 3px 9px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            border-radius: 8px !important;
            line-height: 1.3 !important;
            box-shadow: none !important;
        }
        .store-button:hover {
            background: #f9fafb !important;
            color: #111827 !important;
        }

        /* ========== 手机端搜索框强制不重叠 ========== */
        @media (max-width: 767.98px) {
            .layui-form-item.table-search,
            form.layui-form-item.table-search,
            .table-search {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: center !important;
                gap: 0 !important;
                margin-bottom: 12px !important;
            }
            .layui-form-item.table-search .layui-input-block,
            .layui-form-item.table-search .layui-input-inline,
            .table-search .layui-input-block {
                margin: 0 !important;
                padding: 0 !important;
                flex: 1 1 auto !important;
                width: auto !important;
                max-width: none !important;
            }
            .layui-form-item.table-search input.layui-input,
            .table-search input.layui-input {
                height: 36px !important;
                line-height: 36px !important;
                border-radius: 8px 0 0 8px !important;
                border-right: none !important;
                margin: 0 !important;
                padding-left: 12px !important;
                padding-right: 10px !important;
                box-sizing: border-box !important;
            }
            .layui-form-item.table-search .layui-btn,
            .layui-form-item.table-search .query-button,
            .table-search .layui-btn,
            .table-search .query-button,
            button.layui-btn.query-button,
            .layui-btn.layui-btn-primary.layui-btn-sm.query-button {
                height: 36px !important;
                line-height: 36px !important;
                padding: 0 16px !important;
                margin: 0 !important;
                border: none !important;
                border-radius: 0 8px 8px 0 !important;
                box-shadow: none !important;
                flex-shrink: 0 !important;
                position: relative !important;
                left: 0 !important;
                top: 0 !important;
                transform: none !important;
            }

            .bootstrap-table .fixed-table-toolbar {
                display: flex !important;
                flex-wrap: nowrap !important;
                align-items: center !important;
            }
            .bootstrap-table .fixed-table-toolbar .search {
                display: flex !important;
                flex: 1 1 auto !important;
                margin: 0 !important;
            }
            .bootstrap-table .fixed-table-toolbar .search .form-control {
                height: 36px !important;
                border-radius: 8px 0 0 8px !important;
                border-right: none !important;
            }
            .bootstrap-table .fixed-table-toolbar .search .btn,
            .bootstrap-table .fixed-table-toolbar .btn-search {
                height: 36px !important;
                border-radius: 0 8px 8px 0 !important;
                border: none !important;
                margin: 0 !important;
            }
        }

        /* 筛选按钮缩小 */
        .bootstrap-table .fixed-table-toolbar .btn {
            padding: 3px 8px !important;
            font-size: 12px !important;
            border-radius: 6px !important;
            margin: 2px !important;
        }
        @media (max-width: 767.98px) {
            .bootstrap-table .fixed-table-toolbar .btn {
                padding: 2px 7px !important;
                font-size: 11.5px !important;
            }
        }

        /* 已买到的宝贝 → 订单记录 */
        #sidebar a[href*=\"/user/trade/order\"] .nav-main-link-name,
        #sidebar a[href*=\"trade/order\"] span {
            font-size: 0 !important;
        }
        #sidebar a[href*=\"/user/trade/order\"] .nav-main-link-name::after,
        #sidebar a[href*=\"trade/order\"] span::after {
            content: \"订单记录\" !important;
            font-size: 13px !important;
        }
        @media (max-width: 991.98px) {
            #sidebar a[href*=\"/user/trade/order\"] .nav-main-link-name::after,
            #sidebar a[href*=\"trade/order\"] span::after {
                font-size: 11px !important;
            }
        }

        /* Logo */
        #sidebar .shop-logo,
        #sidebar .content-header img {
            width: 28px !important;
            height: 28px !important;
            border-radius: 8px !important;
        }

        /* 隐藏侧边栏余额数字 */
        #sidebar .nav-main-link .badge,
        #sidebar .nav-main-link .bg-success,
        #sidebar .nav-main-link .bg-danger {
            display: none !important;
        }

        /* 隐藏无用元素 */
        [data-action=\"sidebar_mini_toggle\"] { display: none !important; }
        .bg-body-light .h3,
        .bg-body-light .fs-base,
        .bg-body-light .breadcrumb {
            display: none !important;
        }
        .bg-body-light {
            padding: 0 !important;
            min-height: 0 !important;
        }
        #page-overlay { display: none !important; }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const moreBtn = document.getElementById('mobile-more-btn');
        const sheet = document.getElementById('mobile-more-sheet');
        const backdrop = document.getElementById('mobile-more-backdrop');
        const closeBtn = document.getElementById('mobile-more-close');
        const content = document.getElementById('mobile-more-content');

        function openMore() {
            // 隐藏底部导航已经存在的功能
            const hidePaths = ['/', '/user/trade/order', '/user/recharge', '/user/report/order'];
            const links = document.querySelectorAll('#mobile-more-content .nav-main-link');
            links.forEach(a => {
                const href = a.getAttribute('href') || '';
                if (hidePaths.includes(href) || href === '') {
                    const item = a.closest('.nav-main-item');
                    if (item) item.style.display = 'none';
                }
            });
            // 隐藏空的分组标题（如果分组下所有项都被隐藏）
            document.querySelectorAll('#mobile-more-content .nav-main-heading').forEach(h => {
                let next = h.nextElementSibling;
                let hasVisible = false;
                while (next && !next.classList.contains('nav-main-heading')) {
                    if (next.classList.contains('nav-main-item') && next.style.display !== 'none') {
                        hasVisible = true;
                        break;
                    }
                    next = next.nextElementSibling;
                }
                if (!hasVisible) h.style.display = 'none';
            });
            sheet.classList.add('show');
            backdrop.classList.add('show');
        }
        function closeMore() {
            sheet.classList.remove('show');
            backdrop.classList.remove('show');
        }

        if (moreBtn) moreBtn.addEventListener('click', openMore);
        if (closeBtn) closeBtn.addEventListener('click', closeMore);
        if (backdrop) backdrop.addEventListener('click', closeMore);
    });
    </script>
</head>

<body style=\"background: url('";
        // line 580
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "bg_image", [], "any", false, false, false, 580), "html", null, true);
        yield "') fixed no-repeat;background-size: cover;\">
<div id=\"page-container\" class=\"sidebar-o enable-page-overlay side-scroll page-header-fixed\" style=\"background:#f3f5fa !important;\">
    <nav id=\"sidebar\" aria-label=\"Main Navigation\">
        <div class=\"content-header\">
            <a class=\"fw-semibold text-dual\" href=\"/\" target=\"_blank\">
                <span class=\"smini-visible\"><img src=\"";
        // line 585
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 585), "html", null, true);
        yield "\" class=\"shop-logo\"></span>
                <span class=\"shop-name smini-hidden\">
                    <img src=\"";
        // line 587
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 587), "html", null, true);
        yield "\" class=\"shop-logo\">
                    <span class=\"shop-title\">";
        // line 588
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 588), "html", null, true);
        yield "</span>
                </span>
            </a>
            <div></div>
        </div>
        ";
        // line 593
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Sidebar.html");
        yield "
    </nav>

    <header id=\"page-header\">
        <div class=\"content-header\">
            <div class=\"d-flex align-items-center\">

                ";
        // line 600
        if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 600), "is_merchant", [], "any", false, false, false, 600) == 1) || (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 600), "is_supplier", [], "any", false, false, false, 600) == 1))) {
            // line 601
            yield "                    <a class=\"btn btn-sm store-button\" href=\"/user/store\">
                        <i class=\"fab fa-app-store\"></i> ";
            // line 602
            yield $this->extensions['App\View\Helper']->i18n("应用商店");
            yield "
                    </a>
                ";
        }
        // line 605
        yield "                <div class=\"store-user d-inline-block ms-2\"></div>
            </div>

            <div class=\"d-flex align-items-center\">
                <div class=\"dropdown d-inline-block ms-2\">
                    <button type=\"button\" class=\"btn btn-sm d-flex align-items-center\"
                            id=\"page-header-user-dropdown\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
                        
                        <span class=\"tgks-hdr-avatar-wrap\">
                            <img class=\"rounded-circle tgks-hdr-avatar\"
                                 src=\"";
        // line 615
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 615), "icon", [], "any", true, true, false, 615) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 615), "icon", [], "any", false, false, false, 615))) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 615), "icon", [], "any", false, false, false, 615), "html", null, true);
        } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 615)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 615), "html", null, true);
        } else {
            yield "/favicon.ico";
        }
        yield "\"
                                 alt=\"Header Avatar\">
                            ";
        // line 617
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 617), "name", [], "any", true, true, false, 617) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 617), "name", [], "any", false, false, false, 617))) {
            // line 618
            yield "                                <span class=\"tgks-hdr-level-badge\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 618), "name", [], "any", false, false, false, 618), "html", null, true);
            yield "</span>
                            ";
        }
        // line 620
        yield "                        </span>

                        <span class=\"ms-2 d-inline-flex align-items-center\">
                            <span class=\"tgks-balance\">
                                ¥";
        // line 624
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "balance", [], "any", true, true, false, 624)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "balance", [], "any", false, false, false, 624), 0)) : (0)), 2), "html", null, true);
        yield "
                            </span>
                            <span class=\"tgks-username\">";
        // line 626
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 626), "html", null, true);
        yield "</span>
                        </span>

                        <i class=\"fa fa-fw fa-angle-down d-none d-sm-inline-block opacity-50 ms-1\"></i>
                    </button>

                    <div class=\"dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0\"
                         aria-labelledby=\"page-header-user-dropdown\">
                        <div class=\"p-3 text-center bg-body-light border-bottom rounded-top\">
                            <img class=\"img-avatar img-avatar48 img-avatar-thumb\"
                                 src=\"";
        // line 636
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 636), "icon", [], "any", true, true, false, 636) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 636), "icon", [], "any", false, false, false, 636))) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 636), "icon", [], "any", false, false, false, 636), "html", null, true);
        } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 636)) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 636), "html", null, true);
        } else {
            yield "/favicon.ico";
        }
        yield "\" alt=\"\">
                            <p class=\"mt-2 mb-0 fw-medium text-success\">";
        // line 637
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 637), "html", null, true);
        yield "</p>
                            ";
        // line 638
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 638), "name", [], "any", true, true, false, 638) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 638), "name", [], "any", false, false, false, 638))) {
            // line 639
            yield "                                <p class=\"mb-1\">
                                    <span class=\"badge bg-primary-light text-white\">";
            // line 640
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 640), "name", [], "any", false, false, false, 640), "html", null, true);
            yield "</span>
                                </p>
                            ";
        }
        // line 643
        yield "                            ";
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 643), "name", [], "any", false, false, false, 643))) {
            // line 644
            yield "                                <a class=\"mb-0 text-white fs-sm fw-medium bg-success px-1\" href=\"/user/merchant/open\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "group", [], "any", false, false, false, 644), "name", [], "any", false, false, false, 644), "html", null, true);
            yield "</a>
                            ";
        }
        // line 646
        yield "                        </div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\" href=\"/user/security/login/log\">
                                <span class=\"fs-sm fw-medium\">";
        // line 649
        yield $this->extensions['App\View\Helper']->loadIcon("icon-rizhi");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("登录日志");
        yield "</span>
                            </a>
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\" href=\"/user/personal\">
                                <span class=\"fs-sm fw-medium\">";
        // line 652
        yield $this->extensions['App\View\Helper']->loadIcon("icon-gerenshezhi");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("我的资料");
        yield "</span>
                            </a>
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\" href=\"/user/security\">
                                <span class=\"fs-sm fw-medium\">";
        // line 655
        yield $this->extensions['App\View\Helper']->loadIcon("icon-anquan3");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("安全中心");
        yield "</span>
                            </a>
                        </div>
                        <div role=\"separator\" class=\"dropdown-divider m-0\"></div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\" href=\"javascript:window.location.href='/user/logout';\">
                                <span class=\"fs-sm fw-medium\">";
        // line 661
        yield $this->extensions['App\View\Helper']->loadIcon("icon-logout");
        yield " ";
        yield $this->extensions['App\View\Helper']->i18n("注销登录");
        yield "</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id=\"page-header-loader\" class=\"overlay-header bg-body-extra-light\">
            <div class=\"content-header\">
                <div class=\"w-100 text-center\">
                    <i class=\"fa fa-fw fa-circle-notch fa-spin\"></i>
                </div>
            </div>
        </div>
    </header>
    <!-- Mobile Bottom Navigation -->
    <nav class=\"mobile-bottom-nav d-lg-none\">
        <a href=\"/\" class=\"";
        // line 679
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/"), "html", null, true);
        yield "\">
            <i class=\"fa fa-shopping-bag\"></i>
            <span>购物</span>
        </a>
        <a href=\"/user/trade/order\" class=\"";
        // line 683
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/trade/order"), "html", null, true);
        yield "\">
            <i class=\"fa fa-list-alt\"></i>
            <span>订单</span>
        </a>
        <a href=\"/user/recharge\" class=\"";
        // line 687
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/recharge"), "html", null, true);
        yield "\">
            <i class=\"fa fa-wallet\"></i>
            <span>钱包</span>
        </a>
        <a href=\"/user/report/order\" class=\"";
        // line 691
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\User\Helper']->linkActive("/user/report/order"), "html", null, true);
        yield "\">
            <i class=\"fa fa-shield-alt\"></i>
            <span>维权</span>
        </a>
        <button type=\"button\" id=\"mobile-more-btn\">
            <i class=\"fa fa-th-large\"></i>
            <span>更多</span>
        </button>
    </nav>

    <!-- 更多功能底部弹层 -->
    <div class=\"mobile-more-backdrop d-lg-none\" id=\"mobile-more-backdrop\"></div>
    <div class=\"mobile-more-sheet d-lg-none\" id=\"mobile-more-sheet\">
        <div class=\"mobile-more-sheet-header\">
            <span>全部功能</span>
            <button type=\"button\" id=\"mobile-more-close\" style=\"border:none;background:none;font-size:20px;\">&times;</button>
        </div>
        <div class=\"mobile-more-sheet-body\" id=\"mobile-more-content\">
            ";
        // line 709
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Common/Sidebar.html");
        yield "
        </div>
    </div>



    <main id=\"main-container\">
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Common/Header.html";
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
        return array (  871 => 709,  850 => 691,  843 => 687,  836 => 683,  829 => 679,  806 => 661,  795 => 655,  787 => 652,  779 => 649,  774 => 646,  768 => 644,  765 => 643,  759 => 640,  756 => 639,  754 => 638,  750 => 637,  740 => 636,  727 => 626,  722 => 624,  716 => 620,  710 => 618,  708 => 617,  697 => 615,  685 => 605,  679 => 602,  676 => 601,  674 => 600,  664 => 593,  656 => 588,  652 => 587,  647 => 585,  639 => 580,  84 => 28,  79 => 26,  74 => 24,  70 => 22,  68 => 11,  63 => 9,  59 => 8,  55 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Common/Header.html", "/www/wwwroot/mcy-shop-main/app/View/User/Common/Header.html");
    }
}
