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

/* Index/Header.html */
class __TwigTemplate_f1a9c76188ca356fc17745307fd5f32c extends Template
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
<html lang=\"zh-CN\" data-theme=\"light\">
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, viewport-fit=cover\">
    <title>";
        // line 6
        (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", true, true, false, 6) && CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 6))) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "name", [], "any", false, false, false, 6)) . " - "), "html", null, true)) : (yield ""));
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 6), "html", null, true);
        yield "</title>
    <meta name=\"description\" content=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "description", [], "any", false, false, false, 7)), "html", null, true);
        yield "\">
    <meta name=\"keywords\" content=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "keywords", [], "any", false, false, false, 8)), "html", null, true);
        yield "\">

    ";
        // line 10
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", true, true, false, 10) && CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sku", [], "any", false, false, false, 10))) {
            // line 11
            yield "        <meta property=\"og:title\" content=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "name", [], "any", false, false, false, 11)), "html", null, true);
            yield "\">
        <meta property=\"og:description\"
              content=\"";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((((Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "source", [], "any", false, false, false, 13), "introduce", [], "any", false, false, false, 13))) > 100)) ? ((Twig\Extension\CoreExtension::slice($this->env->getCharset(), Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "source", [], "any", false, false, false, 13), "introduce", [], "any", false, false, false, 13)), 0, 100) . "...")) : (Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "source", [], "any", false, false, false, 13), "introduce", [], "any", false, false, false, 13)))), "html", null, true);
            yield "\">
        <meta property=\"og:image\" content=\"";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((CoreExtension::getAttribute($this->env, $this->source, ($context["request"] ?? null), "url", [], "any", false, false, false, 14) . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "source", [], "any", false, false, false, 14), "picture_thumb_url", [], "any", false, false, false, 14)), "html", null, true);
            yield "\">
        <meta property=\"og:url\" content=\"";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["request"] ?? null), "url", [], "any", false, false, false, 15) . "/item?id=") . CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "id", [], "any", false, false, false, 15)), "html", null, true);
            yield "\">
        <meta property=\"og:type\" content=\"website\">
    ";
        }
        // line 18
        yield "
    <link rel=\"shortcut icon\" href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 19), "html", null, true);
        yield "\">
    ";
        // line 20
        yield $this->extensions['App\View\Helper']->loadCss(["/assets/user/css/index.min.css", "/assets/user/css/tgks-theme.css"], ["/assets/user/css/oneui.min.css", "/assets/user/css/index.css", "/assets/user/css/tgks-theme.css", "/assets/common/js/layui/css/layui.css", "/assets/common/css/select2.min.css", "/assets/common/css/component.css", "/assets/common/css/toastr.min.css", "/assets/common/js/table/bootstrap-table.css", "/assets/common/js/layer/theme/default/layer.css"]);
        // line 33
        yield "

    ";
        // line 35
        yield $this->extensions['App\View\Helper']->loadJs(["/assets/common/js/ready.js"]);
        yield "
    ";
        // line 36
        yield $this->extensions['App\View\User\Helper']->getIndexVar();
        yield "

    <script>
    (function () {
        var KEY = 'mcy-tgks-theme';
        function apply(t) {
            t = t === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.classList.toggle('theme-dark', t === 'dark');
            localStorage.setItem(KEY, t);
            setTimeout(window.__paintLang || function () {}, 30);
        }
        window.__setTheme = apply;
        var saved = localStorage.getItem(KEY);
        apply(saved === 'dark' ? 'dark' : 'light');

        document.addEventListener('click', function (e) {
            if (e.target.closest('#tgks-theme-toggle')) {
                apply(document.documentElement.classList.contains('theme-dark') ? 'light' : 'dark');
            }
            var box = document.getElementById('tgks-mobile-search');
            if (!box) return;
            if (e.target.closest('#tgks-mobile-search-btn')) {
                box.hidden = false;
                var input = box.querySelector('input');
                if (input) setTimeout(function () { input.focus(); }, 40);
            }
            if (e.target.closest('#tgks-mobile-search-close')) {
                box.hidden = true;
            }
        });
    })();
    </script>

    ";
        // line 70
        yield $this->extensions['App\View\Helper']->hook($this->extensions['App\View\Helper']->env(), $this->extensions['App\View\Helper']->point("INDEX_HEADER"), 1);
        yield "

    <style id=\"tgks-fix\">
            /* 订单查询：与其它图标按钮同色 */
            /* 语言下拉面板：加宽 + 字略小，完整显示国家/语言名 */
        .select2-container--open .select2-dropdown,
        .FAKESECRET_u3v4w5x6y7z8a9b0c1d2,
        body .select2-container .select2-dropdown {
            min-width: 140px !important;
            width: auto !important;
            max-width: 200px !important;
            z-index: 2000 !important;
        }
        .select2-results__option {
            font-size: 12px !important;
            padding: 6px 10px !important;
            line-height: 1.35 !important;
            white-space: nowrap !important;
        }
        .select2-results__option .select2-item,
        .select2-results__option .table-item-name {
            font-size: 12px !important;
            max-width: none !important;
            overflow: visible !important;
            text-overflow: clip !important;
            white-space: nowrap !important;
        }
        .select2-results__option img.table-item-icon,
        .select2-results__option .table-item-icon {
            width: 14px !important;
            height: 14px !important;
            margin-right: 6px !important;
            flex-shrink: 0;
        }
        .select2-results__option .select2-item {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
    .tgks-order-link {
        background: #f3f4f6 !important;
        border: 1px solid #e5e7eb !important;
        color: #4b5563 !important;
    }
    .tgks-order-link:hover {
        background: #eef0f4 !important;
        color: #111 !important;
        filter: none;
    }
    .tgks-order-link .fa {
        font-size: 14px;
    }
    html.theme-dark .tgks-order-link {
        background: #1a2236 !important;
        border-color: #243049 !important;
        color: #c7d0e0 !important;
    }
    html.theme-dark .tgks-order-link:hover {
        background: #243049 !important;
        color: #eef2ff !important;
    }
    @media (max-width: 767px) {
        .tgks-order-link {
            width: 34px;
            min-width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 50%;
        }
        .tgks-order-text {
            display: none !important;
        }
    }

    /* 语言切换：缩小宽度 */
    .tgks-topbar .language-select-theme,
    .tgks-topbar .select2-container.language-select-theme {
        width: 72px !important;
        min-width: 72px !important;
        max-width: 80px !important;
    }
    .tgks-topbar .language-select-theme .select2-selection--single,
    .tgks-topbar .select2-container.language-select-theme .select2-selection {
        height: 34px !important;
        min-height: 34px !important;
        border-radius: 999px !important;
        padding: 0 !important;
    }
    .tgks-topbar .language-select-theme .select2-selection__rendered {
        height: 34px !important;
        line-height: 34px !important;
        padding: 0 20px 0 8px !important;
        font-size: 11px !important;
    }
    .tgks-topbar .language-select-theme .table-item-name {
        font-size: 11px !important;
        max-width: 36px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .tgks-topbar .language-select-theme img.table-item-icon,
    .tgks-topbar .language-select-theme .table-item-icon {
        width: 12px !important;
        height: 12px !important;
    }
    .tgks-topbar .language-select-theme .select2-selection__arrow {
        height: 34px !important;
        width: 16px !important;
        right: 2px !important;
    }
    @media (max-width: 767px) {
        .tgks-topbar .language-select-theme,
        .tgks-topbar .select2-container.language-select-theme {
            width: 56px !important;
            min-width: 56px !important;
            max-width: 64px !important;
        }
        .tgks-topbar .language-select-theme .table-item-name {
            max-width: 26px;
            font-size: 10px !important;
        }
    }

    /* 隐藏加入购物车 */
    .btn-add-cart,
    button.btn-add-cart,
    .checkout-btn.btn-add-cart {
        display: none !important;
        visibility: hidden !important;
        width: 0 !important;
        height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        pointer-events: none !important;
    }

    html, body, #page-container {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }
    html, body.tgks-body, #page-container, #main-container {
        background: #f3f5fa !important;
        background-image: none !important;
    }
    html.theme-dark, html.theme-dark body.tgks-body,
    html.theme-dark #page-container, html.theme-dark #main-container {
        background: #0b0f1a !important;
        background-image: none !important;
    }
    body.tgks-body {
        min-height: 100vh;
        color: #111;
        padding-bottom: 72px;
        touch-action: manipulation;
    }
    html.theme-dark body.tgks-body { color: #eef2ff; }

    #page-header, .bg-nav-primary-darker, .bg-black-10 {
        display: none !important;
    }

    .tgks-topbar {
        position: sticky; top: 0; z-index: 1000;
        background: rgba(255,255,255,.92);
        backdrop-filter: blur(16px);
        border-bottom: 1px solid #e5e7eb;
        overflow: visible;
    }
    html.theme-dark .tgks-topbar {
        background: rgba(12,16,28,.92);
        border-bottom-color: #243049;
    }
    .tgks-topbar-inner {
        max-width: 1280px; margin: 0 auto;
        padding: 12px 16px;
        display: flex; align-items: center; gap: 10px;
        overflow: visible;
    }
    .tgks-brand {
        display: flex; align-items: center; gap: 8px;
        text-decoration: none; color: inherit; font-weight: 700;
        flex-shrink: 0;
    }
    .tgks-logo { width: 28px; height: 28px; border-radius: 8px; object-fit: cover; }
    .tgks-search { flex: 1; max-width: 420px; position: relative; }
    .tgks-search .form-control {
        border-radius: 999px; padding-right: 40px;
        border: 1px solid #e5e7eb; background: #f8fafc;
    }
    .tgks-search-btn {
        position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
        border: none; background: transparent; color: #6b7280; cursor: pointer;
    }
    .tgks-topbar-right {
        display: flex; align-items: center; gap: 8px; margin-left: auto; flex-shrink: 0;
        overflow: visible;
    }

    .tgks-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 34px;
        min-width: 34px;
        padding: 0 10px;
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        background: #f3f4f6;
        color: #4b5563;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
        line-height: 1;
    }
    .tgks-icon-btn:hover { background: #eef0f4; color: #111; }
    html.theme-dark .tgks-icon-btn {
        background: #1a2236;
        border-color: #243049;
        color: #c7d0e0;
    }

    .tgks-theme-toggle {
        width: 36px;
        height: 36px;
        padding: 0;
        border: 1px solid #e5e7eb;
        border-radius: 50%;
        background: transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    html.theme-dark .tgks-theme-toggle { border-color: #243049; }
    .tgks-taiji {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        position: relative;
        overflow: hidden;
        background: linear-gradient(90deg, #111 50%, #f5f5f5 50%);
        box-shadow: inset 0 0 0 1px rgba(0,0,0,.08);
    }
    .tgks-taiji-sun,
    .tgks-taiji-moon {
        position: absolute;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        left: 50%;
        transform: translateX(-50%);
    }
    .tgks-taiji-sun {
        top: 0;
        background: #f5f5f5;
        box-shadow: inset 0 0 0 2px #111;
    }
    .tgks-taiji-moon {
        bottom: 0;
        background: #111;
        box-shadow: inset 0 0 0 2px #f5f5f5;
    }

    .tgks-mobile-search {
        position: sticky;
        top: 56px;
        z-index: 999;
        padding: 8px 12px;
        background: rgba(255,255,255,.96);
        border-bottom: 1px solid #e5e7eb;
        backdrop-filter: blur(12px);
    }
    html.theme-dark .tgks-mobile-search {
        background: rgba(12,16,28,.96);
        border-bottom-color: #243049;
    }
    .tgks-mobile-search[hidden] { display: none !important; }
    .tgks-mobile-search-inner {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tgks-mobile-search-inner .form-control {
        flex: 1;
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        padding: 8px 14px;
        background: #fff;
    }
    html.theme-dark .tgks-mobile-search-inner .form-control {
        background: #141a2a;
        border-color: #243049;
        color: #eef2ff;
    }
    .tgks-mobile-search-inner .tgks-search-btn {
        position: static;
        transform: none;
        padding: 6px 10px;
    }
    .tgks-search-close {
        border: none;
        background: transparent;
        font-size: 22px;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
        padding: 0 4px;
    }

    .tgks-user-btn {
        display: inline-flex; align-items: center; gap: 6px;
        text-decoration: none; color: inherit; font-size: 13px;
        overflow: visible;
    }
    .tgks-avatar-wrap {
        position: relative;
        display: inline-block;
        width: 28px;
        height: 28px;
        flex-shrink: 0;
    }
    .tgks-avatar {
        width: 28px; height: 28px; border-radius: 50%; object-fit: cover;
        display: block;
        border: 1px solid rgba(0,0,0,.06);
    }
    .tgks-level-badge {
        position: absolute;
        left: 50%;
        bottom: -8px;
        transform: translateX(-50%);
        max-width: 52px;
        padding: 0 5px;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.35;
        color: #fff;
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        border-radius: 999px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        box-shadow: 0 1px 3px rgba(91,33,182,.4);
        pointer-events: none;
        z-index: 2;
    }
    .tgks-level {
        background: #5b6cff; color: #fff; font-size: 11px;
        padding: 1px 6px; border-radius: 6px; margin-right: 4px;
    }
    html.theme-dark .tgks-avatar {
        border-color: #243049;
    }

    .tgks-main { max-width: 1280px; margin: 0 auto; padding: 16px 16px 40px; }
    .tgks-layout {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 18px;
        align-items: start;
    }

    aside.tgks-sidebar {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px 12px;
        max-width: 240px;
        overflow: hidden;
        position: sticky;
        top: 72px;
        box-shadow: 0 4px 16px rgba(15,23,42,.04);
    }
    html.theme-dark aside.tgks-sidebar {
        background: #141a2a;
        border-color: #243049;
    }
    aside.tgks-sidebar img,
    aside.tgks-sidebar .tgks-cat-icon,
    .tgks-cat-nav img,
    .tgks-cat-item img {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
    .tgks-side-title {
        font-size: 11px; letter-spacing: .12em;
        color: #6b7280; margin: 0 0 10px 4px; font-weight: 700;
    }
    .tgks-cat-nav { display: flex; flex-direction: column; gap: 4px; }
    .tgks-cat-item {
        display: flex; align-items: center; gap: 8px;
        padding: 10px 12px; border-radius: 12px;
        color: inherit; text-decoration: none; font-size: 14px;
    }
    .tgks-cat-item:hover { background: rgba(91,108,255,.08); }
    .tgks-cat-item.active {
        background: linear-gradient(135deg, rgba(91,108,255,.18), rgba(139,92,246,.12));
        color: #5b6cff; font-weight: 600;
    }
    .tgks-cat-item em {
        margin-left: auto; font-style: normal; font-size: 12px; color: #6b7280;
    }
    .tgks-cat-parent {
        display: flex; align-items: center; gap: 8px;
        padding: 8px 12px; font-size: 12px; font-weight: 600; color: #6b7280;
    }
    .tgks-cat-children {
        padding-left: 8px; display: flex; flex-direction: column; gap: 2px;
    }

    .tgks-page-head { margin-bottom: 16px; text-align: left !important; }
    .tgks-breadcrumb { font-size: 12px; color: #6b7280; margin-bottom: 4px; }
    .tgks-h1 {
        margin: 0 0 4px; font-size: 26px; font-weight: 800;
        line-height: 1.2; text-align: left !important;
    }
    .tgks-sub {
        margin: 0; font-size: 13px; color: #6b7280;
        text-align: left !important; display: block !important;
    }

    .tgks-list { display: flex; flex-direction: column; gap: 10px; }
    .tgks-list-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 14px; background: #fff;
        border: 1px solid #e5e7eb; border-radius: 14px;
        text-decoration: none; color: inherit;
        transition: .15s ease;
        box-shadow: 0 2px 10px rgba(15,23,42,.04);
    }
    html.theme-dark .tgks-list-item {
        background: #141a2a; border-color: #243049; color: #eef2ff;
    }
    .tgks-list-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(15,23,42,.08);
        border-color: rgba(91,108,255,.35);
    }
    .tgks-list-icon {
        width: 42px !important; height: 42px !important;
        min-width: 42px !important; max-width: 42px !important;
        border-radius: 10px !important; object-fit: cover !important;
        flex: 0 0 42px !important; display: block !important;
    }
    .tgks-list-body { flex: 1; min-width: 0; }
    .tgks-list-title {
        font-size: 15px; font-weight: 700; line-height: 1.35;
        margin-bottom: 4px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .tgks-list-meta { display: flex; gap: 12px; font-size: 12px; color: #6b7280; }
    .tgks-list-price {
        font-size: 18px; font-weight: 800; color: #ff5c8a;
        flex-shrink: 0; padding-left: 8px;
    }
    .tgks-list-item.is-soldout { opacity: .55; }
    .tgks-empty {
        text-align: center; padding: 60px 20px; color: #6b7280;
        background: #fff; border-radius: 16px; border: 1px solid #e5e7eb;
    }

    @media (max-width: 991px) {
        .tgks-main { padding: 12px 12px 40px !important; }
        .tgks-layout {
            display: flex !important;
            flex-direction: column !important;
            gap: 12px !important;
            width: 100% !important;
        }
        aside.tgks-sidebar {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .tgks-side-title { display: none !important; }
        .tgks-h1 { font-size: 20px !important; }
        .tgks-sub, .tgks-breadcrumb { display: none !important; }
        .tgks-list-icon {
            width: 36px !important; height: 36px !important;
            min-width: 36px !important; max-width: 36px !important;
        }
        .tgks-order-text { display: none !important; }
    }
    </style>

    <script>
    (function () {
        function paintLang() {
            var dark = document.documentElement.classList.contains('theme-dark');
            var bg = dark ? '#1a2236' : '#f3f4f6';
            var bd = dark ? '#243049' : '#e5e7eb';
            var fg = dark ? '#c7d0e0' : '#4b5563';
            var isMobile = window.innerWidth <= 767;
            var boxW = isMobile ? '56px' : '72px';

            document.querySelectorAll('.tgks-topbar .language-select-theme, .tgks-topbar .select2-container.language-select-theme').forEach(function (el) {
                el.style.setProperty('width', boxW, 'important');
                el.style.setProperty('min-width', boxW, 'important');
                el.style.setProperty('max-width', isMobile ? '64px' : '80px', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme .select2-selection--single, .tgks-topbar .select2-container.language-select-theme .select2-selection').forEach(function (el) {
                el.style.setProperty('background', bg, 'important');
                el.style.setProperty('background-color', bg, 'important');
                el.style.setProperty('border', '1px solid ' + bd, 'important');
                el.style.setProperty('border-radius', '999px', 'important');
                el.style.setProperty('height', '34px', 'important');
                el.style.setProperty('min-height', '34px', 'important');
                el.style.setProperty('box-shadow', 'none', 'important');
                el.style.setProperty('display', 'flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme .select2-selection__rendered').forEach(function (el) {
                el.style.setProperty('display', 'flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
                el.style.setProperty('height', '34px', 'important');
                el.style.setProperty('padding', '0 18px 0 8px', 'important');
                el.style.setProperty('margin', '0', 'important');
                el.style.setProperty('color', fg, 'important');
                el.style.setProperty('font-size', '11px', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme .select2-item').forEach(function (el) {
                el.style.setProperty('display', 'inline-flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
                el.style.setProperty('gap', '4px', 'important');
                el.style.setProperty('margin', '0', 'important');
                el.style.setProperty('padding', '0', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme .table-item-name').forEach(function (el) {
                el.style.setProperty('color', fg, 'important');
                el.style.setProperty('font-size', isMobile ? '10px' : '11px', 'important');
                el.style.setProperty('line-height', '1', 'important');
                el.style.setProperty('margin', '0', 'important');
                el.style.setProperty('max-width', isMobile ? '26px' : '36px', 'important');
                el.style.setProperty('overflow', 'hidden', 'important');
                el.style.setProperty('text-overflow', 'ellipsis', 'important');
                el.style.setProperty('white-space', 'nowrap', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme img.table-item-icon, .tgks-topbar .language-select-theme .table-item-icon').forEach(function (el) {
                el.style.setProperty('width', '12px', 'important');
                el.style.setProperty('height', '12px', 'important');
                el.style.setProperty('margin', '0', 'important');
                el.style.setProperty('display', 'block', 'important');
            });
            document.querySelectorAll('.tgks-topbar .language-select-theme .select2-selection__arrow').forEach(function (el) {
                el.style.setProperty('height', '34px', 'important');
                el.style.setProperty('width', '16px', 'important');
                el.style.setProperty('top', '0', 'important');
                el.style.setProperty('right', '2px', 'important');
                el.style.setProperty('display', 'flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
            });
        }
        window.__paintLang = paintLang;

        function hideCart() {
            document.querySelectorAll('.btn-add-cart, button.btn-add-cart').forEach(function (el) {
                el.style.setProperty('display', 'none', 'important');
                try { el.remove(); } catch (e) {}
            });
        }
        function syncStockBtns() {
            var current = document.querySelector('.sku-item.sku-current');
            var available = true;
            if (current) {
                var v = current.getAttribute('data-stock-available');
                available = (v === '1' || v === 'true' || v === true || v === 'True');
            }
            document.querySelectorAll('.shop-checkout-btn.have-stock').forEach(function (el) {
                el.style.setProperty('display', available ? 'flex' : 'none', 'important');
            });
            document.querySelectorAll('.shop-checkout-btn.no-stock').forEach(function (el) {
                el.style.setProperty('display', available ? 'none' : 'block', 'important');
            });
        }
        function runItemFix() {
            hideCart();
            syncStockBtns();
        }

        function boot() {
            paintLang();
            runItemFix();
            setTimeout(paintLang, 50);
            setTimeout(runItemFix, 50);
            setTimeout(paintLang, 300);
            setTimeout(runItemFix, 300);
            setTimeout(paintLang, 1000);
            setTimeout(runItemFix, 1000);
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', boot);
        } else {
            boot();
        }
        window.addEventListener('load', function () {
            paintLang();
            runItemFix();
            setTimeout(runItemFix, 300);
        });
        document.addEventListener('click', function (e) {
            if (e.target.closest('.sku-item, [class*=\"sku-item-btn\"]')) {
                setTimeout(runItemFix, 30);
                setTimeout(runItemFix, 150);
            }
        });
    })();
    </script>
</head>

<body class=\"tgks-body\">
<div id=\"page-container\" class=\"page-header-dark main-content-boxed tgks-wrap\">

    <header class=\"tgks-topbar\">
        <div class=\"tgks-topbar-inner\">
            <a class=\"tgks-brand\" href=\"/\">
                <img src=\"";
        // line 690
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "logo", [], "any", false, false, false, 690), "html", null, true);
        yield "\" class=\"tgks-logo\" alt=\"logo\">
                <span class=\"tgks-shop-name\">";
        // line 691
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "title", [], "any", false, false, false, 691), "html", null, true);
        yield "</span>
            </a>

            <form class=\"tgks-search d-none d-md-flex\" action=\"/\" method=\"get\">
                <input type=\"text\" name=\"keywords\" value=\"";
        // line 695
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("keywords", $context)) ? (Twig\Extension\CoreExtension::default(($context["keywords"] ?? null), "")) : ("")), "html", null, true);
        yield "\"
                       class=\"form-control\" placeholder=\"";
        // line 696
        yield $this->extensions['App\View\Helper']->i18n("搜索商品");
        yield "..\">
                <button type=\"submit\" class=\"tgks-search-btn\" aria-label=\"search\">
                    <i class=\"fa fa-search\"></i>
                </button>
            </form>

            <div class=\"tgks-topbar-right\">
                <button type=\"button\" class=\"tgks-icon-btn d-md-none\" id=\"tgks-mobile-search-btn\" aria-label=\"搜索\">
                    <i class=\"fa fa-search\"></i>
                </button>

                <a href=\"/search\" class=\"tgks-icon-btn tgks-order-link\" title=\"订单查询\" aria-label=\"订单查询\">
                 <i class=\"fa fa-list-alt\"></i>
                 <span class=\"tgks-order-text d-none d-sm-inline\">订单查询</span>
                </a>

                <button type=\"button\" class=\"tgks-theme-toggle\" id=\"tgks-theme-toggle\" title=\"切换亮/暗\" aria-label=\"切换主题\">
                    <span class=\"tgks-taiji\" aria-hidden=\"true\">
                        <span class=\"tgks-taiji-sun\"></span>
                        <span class=\"tgks-taiji-moon\"></span>
                    </span>
                </button>

                <div class=\"dropdown d-inline-block\">
                    <a href=\"";
        // line 720
        yield ((($context["user"] ?? null)) ? ("javascript:void(0);") : ("/login?goto=/"));
        yield "\"
                       class=\"tgks-user-btn\"
                       ";
        // line 722
        if (($context["user"] ?? null)) {
            yield "id=\"page-header-user-dropdown\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\"";
        }
        yield ">
                        <span class=\"tgks-avatar-wrap\">
                            <img class=\"tgks-avatar\"
                                 src=\"";
        // line 725
        if (($context["user"] ?? null)) {
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 725), "icon", [], "any", true, true, false, 725) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 725), "icon", [], "any", false, false, false, 725))) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 725), "icon", [], "any", false, false, false, 725), "html", null, true);
            } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 725)) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 725), "html", null, true);
            } else {
                yield "/favicon.ico";
            }
        } else {
            yield "/favicon.ico";
        }
        yield "\"
                                 alt=\"\">
                            ";
        // line 727
        if (((($context["user"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 727), "name", [], "any", true, true, false, 727)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 727), "name", [], "any", false, false, false, 727))) {
            // line 728
            yield "                                <span class=\"tgks-level-badge d-sm-none\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 728), "name", [], "any", false, false, false, 728), "html", null, true);
            yield "</span>
                            ";
        }
        // line 730
        yield "                        </span>
                        <span class=\"tgks-uname d-none d-sm-inline\">
                            ";
        // line 732
        if (((($context["user"] ?? null) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 732), "name", [], "any", true, true, false, 732)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 732), "name", [], "any", false, false, false, 732))) {
            // line 733
            yield "                                <span class=\"tgks-level\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 733), "name", [], "any", false, false, false, 733), "html", null, true);
            yield "</span>
                            ";
        }
        // line 735
        yield "                            ";
        ((($context["user"] ?? null)) ? (yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 735), "html", null, true)) : (yield $this->extensions['App\View\Helper']->i18n("登录/注册")));
        yield "
                        </span>
                    </a>
                    ";
        // line 738
        if (($context["user"] ?? null)) {
            // line 739
            yield "                    <div class=\"dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0 tgks-dropdown\"
                         aria-labelledby=\"page-header-user-dropdown\">
                        <div class=\"p-3 text-center border-bottom rounded-top\"
                             style=\"cursor:pointer;\" onclick=\"location.href='/user/personal'\">
                            <img class=\"img-avatar img-avatar48 img-avatar-thumb\"
                                 src=\"";
            // line 744
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 744), "icon", [], "any", true, true, false, 744) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 744), "icon", [], "any", false, false, false, 744))) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 744), "icon", [], "any", false, false, false, 744), "html", null, true);
            } elseif (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 744)) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "avatar", [], "any", false, false, false, 744), "html", null, true);
            } else {
                yield "/favicon.ico";
            }
            yield "\"
                                 alt=\"\">
                            <p class=\"mt-2 mb-0 fw-medium\">";
            // line 746
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 746), "html", null, true);
            yield "</p>
                            ";
            // line 747
            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, true, false, 747), "name", [], "any", true, true, false, 747) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 747), "name", [], "any", false, false, false, 747))) {
                // line 748
                yield "                                <p class=\"mb-0\"><span class=\"tgks-level\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "level", [], "any", false, false, false, 748), "name", [], "any", false, false, false, 748), "html", null, true);
                yield "</span></p>
                            ";
            }
            // line 750
            yield "                        </div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item d-flex align-items-center justify-content-between\"
                               href=\"/user/recharge\" target=\"_blank\">
                                <span>";
            // line 754
            yield $this->extensions['App\View\Helper']->loadIcon("icon-qianbao2");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("我的钱包");
            yield "</span>
                                <span class=\"badge rounded-pill bg-primary ms-2\">";
            // line 755
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "balance", [], "any", false, false, false, 755), "html", null, true);
            yield "</span>
                            </a>
                            <a class=\"dropdown-item\" href=\"/user/trade/order\" target=\"_blank\">
                                ";
            // line 758
            yield $this->extensions['App\View\Helper']->loadIcon("icon-dingdan4");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("我的订单");
            yield "
                            </a>
                            <a class=\"dropdown-item\" href=\"/user/security\" target=\"_blank\">
                                ";
            // line 761
            yield $this->extensions['App\View\Helper']->loadIcon("icon-gerenshezhi");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("个人设置");
            yield "
                            </a>
                        </div>
                        <div role=\"separator\" class=\"dropdown-divider m-0\"></div>
                        <div class=\"p-2\">
                            <a class=\"dropdown-item text-danger\" href=\"/user/logout\">
                                ";
            // line 767
            yield $this->extensions['App\View\Helper']->loadIcon("icon-logout");
            yield " ";
            yield $this->extensions['App\View\Helper']->i18n("注销登录");
            yield "
                            </a>
                        </div>
                    </div>
                    ";
        }
        // line 772
        yield "                </div>

                ";
        // line 774
        yield $this->extensions['App\View\User\Helper']->getViewLanguages();
        yield "
            </div>
        </div>
    </header>

    <div class=\"tgks-mobile-search d-md-none\" id=\"tgks-mobile-search\" hidden>
        <form action=\"/\" method=\"get\" class=\"tgks-mobile-search-inner\">
            <input type=\"text\" name=\"keywords\" class=\"form-control\" placeholder=\"";
        // line 781
        yield $this->extensions['App\View\Helper']->i18n("搜索商品");
        yield "..\">
            <button type=\"submit\" class=\"tgks-search-btn\" aria-label=\"search\"><i class=\"fa fa-search\"></i></button>
            <button type=\"button\" class=\"tgks-search-close\" id=\"tgks-mobile-search-close\" aria-label=\"关闭\">×</button>
        </form>
    </div>

    <main id=\"main-container\">";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Index/Header.html";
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
        return array (  952 => 781,  942 => 774,  938 => 772,  928 => 767,  917 => 761,  909 => 758,  903 => 755,  897 => 754,  891 => 750,  885 => 748,  883 => 747,  879 => 746,  868 => 744,  861 => 739,  859 => 738,  852 => 735,  846 => 733,  844 => 732,  840 => 730,  834 => 728,  832 => 727,  817 => 725,  809 => 722,  804 => 720,  777 => 696,  773 => 695,  766 => 691,  762 => 690,  139 => 70,  102 => 36,  98 => 35,  94 => 33,  92 => 20,  88 => 19,  85 => 18,  79 => 15,  75 => 14,  71 => 13,  65 => 11,  63 => 10,  58 => 8,  54 => 7,  49 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Header.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Header.html");
    }
}
