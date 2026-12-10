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

/* Index/Home.html */
class __TwigTemplate_33a1576e78df19b3417e473c8669b54f extends Template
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
        $macros["_self"] = $this->macros["_self"] = $this;
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Header.html");
        yield "

";
        // line 3
        $context["items"] = $this->extensions['App\View\User\Helper']->getItems();
        // line 4
        $context["raw_cid"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 4), "get", ["cid"], "method", false, false, false, 4);
        // line 5
        if (((null === ($context["raw_cid"] ?? null)) || (($context["raw_cid"] ?? null) == ""))) {
            // line 6
            yield "    ";
            $context["current_cid"] = "0";
        } else {
            // line 8
            yield "    ";
            $context["current_cid"] = (($context["raw_cid"] ?? null) . "");
        }
        // line 10
        yield "
";
        // line 34
        yield "
<style>
/* ===== 全站禁止横向滚动 ===== */
html, body {
  max-width: 100% !important;
  overflow-x: hidden !important;
  touch-action: manipulation;
  -ms-touch-action: manipulation;
}
#page-container,
#main-container,
.tgks-main,
.tgks-layout,
.tgks-content,
.tgks-list,
.tgks-list-item,
.tgks-m-cats,
.tgks-notice,
.tgks-qlinks {
  max-width: 100% !important;
  box-sizing: border-box !important;
}
.tgks-main {
  overflow-x: hidden !important;
  width: 100% !important;
}

/* ===== 快捷入口（公告上方） ===== */
.tgks-qlinks {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 10px;
  margin-bottom: 12px;
  width: 100%;
}
.tgks-qlinks a {
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 12px 8px;
  border-radius: 12px;
  background: #fff;
  border: 1px solid #e8eaef;
  color: #1f2937;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 1px 3px rgba(0,0,0,.04);
  transition: all .2s ease;
  min-height: 44px;
  box-sizing: border-box;
}
.tgks-qlinks a:hover {
  background: linear-gradient(135deg, #5b21b6, #7c3aed);
  color: #fff !important;
  border-color: transparent;
  box-shadow: 0 4px 12px rgba(91, 33, 182, 0.3);
  transform: translateY(-1px);
}
html.theme-dark .tgks-qlinks a {
  background: #141a2a;
  border-color: #243049;
  color: #e5e7eb;
}
html.theme-dark .tgks-qlinks a:hover {
  background: linear-gradient(135deg, #5b21b6, #7c3aed);
  color: #fff !important;
}

/* 公告 */
.tgks-notice {
  background: #fff;
  border: 1px solid #e8eaef;
  border-radius: 14px;
  padding: 12px 14px;
  margin-bottom: 12px;
  width: 100%;
}
.tgks-notice-title {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
  font-weight: 700;
  color: #5b6cff;
  margin-bottom: 8px;
}
.tgks-notice-body {
  font-size: 13px;
  line-height: 1.6;
  color: #4b5563;
  word-break: break-word;
  overflow-wrap: anywhere;
}
html.theme-dark .tgks-notice {
  background: #141a2a;
  border-color: #243049;
}
html.theme-dark .tgks-notice-body {
  color: #c7d0e0;
}

/* ===== 商品名称：电脑端最多两行完整显示 ===== */
.tgks-list-title,
.tgks-list-title span,
.tgks-list-title * {
  font-size: 14px !important;
  font-weight: 500 !important;
  line-height: 1.45 !important;
  color: #1f2937 !important;
  max-width: 100% !important;
  overflow: hidden !important;
  display: -webkit-box !important;
  -webkit-box-orient: vertical !important;
  -webkit-line-clamp: 2 !important;
  white-space: normal !important;
  text-overflow: ellipsis !important;
  word-break: break-word !important;
}
html.theme-dark .tgks-list-title,
html.theme-dark .tgks-list-title span,
html.theme-dark .tgks-list-title * {
  color: #e5e7eb !important;
}

/* 电脑端选中 */
.tgks-cat-item.active,
.tgks-cat-nav a.active,
a.tgks-cat-item.active,
aside.tgks-sidebar a.tgks-cat-item.active {
  background: linear-gradient(135deg, #5b21b6, #7c3aed) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  border-radius: 8px !important;
  box-shadow: 0 2px 8px rgba(91, 33, 182, 0.4) !important;
}
.tgks-cat-item.active span,
.tgks-cat-nav a.active span {
  color: #ffffff !important;
}

/* 手机分类选中 */
nav.tgks-m-cats a.is-on,
nav.tgks-m-cats a.active,
.tgks-m-cats a.is-on,
.tgks-m-cats a.active {
  background: linear-gradient(135deg, #5b21b6, #7c3aed) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  box-shadow: 0 2px 10px rgba(91, 33, 182, 0.45) !important;
}

@media (max-width: 991px) {
  aside.tgks-sidebar { display: none !important; }

  .tgks-layout {
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
    width: 100% !important;
  }

  .tgks-content { width: 100% !important; }

  .tgks-main {
    padding: 10px 12px 40px !important;
    width: 100% !important;
  }

  .tgks-qlinks {
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-bottom: 10px;
  }
  .tgks-qlinks a {
    font-size: 12px;
    padding: 10px 6px;
  }

  .tgks-m-cats {
    display: flex !important;
    align-items: center;
    gap: 8px;
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    margin: 0 0 8px 0 !important;
    padding: 6px !important;
    background: #fff !important;
    border: 1px solid #e8eaef !important;
    border-radius: 12px !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    -ms-overflow-style: none;
    position: static !important;
  }
  .tgks-m-cats::-webkit-scrollbar { display: none; }

  .tgks-m-cats a {
    flex: 0 0 auto !important;
    white-space: nowrap !important;
    padding: 8px 14px !important;
    border-radius: 999px !important;
    text-decoration: none !important;
    font-size: 13px !important;
    line-height: 1.2 !important;
    color: #374151 !important;
    background: #f3f4f6 !important;
    border: none !important;
    font-weight: 500 !important;
  }

  .tgks-m-cats a.is-on,
  .tgks-m-cats a.active {
    background: linear-gradient(135deg, #5b21b6, #7c3aed) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 10px rgba(91, 33, 182, 0.45) !important;
  }

  .tgks-list { width: 100% !important; }
  .tgks-list-item {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    padding: 10px 12px !important;
    gap: 10px !important;
    overflow: hidden !important;
  }
  .tgks-list-icon {
    width: 36px !important;
    height: 36px !important;
    min-width: 36px !important;
    max-width: 36px !important;
    flex: 0 0 36px !important;
  }
  .tgks-list-body {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
  }
  /* 手机端商品名单行省略 */
  .tgks-list-title,
  .tgks-list-title span,
  .tgks-list-title * {
    display: block !important;
    -webkit-line-clamp: unset !important;
    white-space: nowrap !important;
    text-overflow: ellipsis !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1.45 !important;
    max-width: 100% !important;
    overflow: hidden !important;
  }
  .tgks-list-price {
    flex: 0 0 auto !important;
    font-size: 15px !important;
    padding-left: 4px !important;
  }

  .tgks-page-head { margin-bottom: 8px !important; }
  .tgks-h1 { font-size: 18px !important; }
  .tgks-sub, .tgks-breadcrumb { display: none !important; }

  .tgks-notice {
    padding: 10px 12px !important;
    margin-bottom: 10px !important;
  }
}

@media (max-width: 420px) {
  .tgks-qlinks {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (min-width: 992px) {
  .tgks-m-cats { display: none !important; }
}
</style>

<main class=\"tgks-main\">
    ";
        // line 321
        yield "    ";
        $context["qlinks"] = $this->extensions['App\View\User\Helper']->getQuickLinks();
        // line 322
        yield "    ";
        if ( !Twig\Extension\CoreExtension::testEmpty(($context["qlinks"] ?? null))) {
            // line 323
            yield "    <nav class=\"tgks-qlinks\" aria-label=\"快捷入口\">
      ";
            // line 324
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["qlinks"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
                // line 325
                yield "        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["link"], "url", [], "any", false, false, false, 325), "html", null, true);
                yield "\" target=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["link"], "target", [], "any", false, false, false, 325), "html", null, true);
                yield "\" rel=\"noopener noreferrer\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["link"], "text", [], "any", false, false, false, 325), "html", null, true);
                yield "</a>
      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['link'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 327
            yield "    </nav>
    ";
        }
        // line 329
        yield "
    ";
        // line 330
        if (((Twig\Extension\CoreExtension::testEmpty(($context["keywords"] ?? null)) && CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "notice", [], "any", true, true, false, 330)) && CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "notice", [], "any", false, false, false, 330))) {
            // line 331
            yield "        <div class=\"tgks-notice\">
            <div class=\"tgks-notice-title\">
                <span>📢</span>
                <span>";
            // line 334
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("公告"), "html", null, true);
            yield "</span>
            </div>
            <div class=\"tgks-notice-body\">
                ";
            // line 337
            yield $this->extensions['App\View\Helper']->i18n(CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "notice", [], "any", false, false, false, 337));
            yield "
            </div>
        </div>
    ";
        }
        // line 341
        yield "
    ";
        // line 343
        yield "    <nav class=\"tgks-m-cats\" aria-label=\"分类\">
        ";
        // line 344
        $context["home_on"] = (($context["current_cid"] ?? null) == "0");
        // line 345
        yield "        <a href=\"/\"
           class=\"";
        // line 346
        yield ((($context["home_on"] ?? null)) ? ("is-on") : (""));
        yield "\"
           ";
        // line 347
        if (($context["home_on"] ?? null)) {
            yield "style=\"background:linear-gradient(135deg,#5b21b6,#7c3aed)!important;color:#fff!important;font-weight:700!important;\"";
        }
        yield ">
            推荐
        </a>
        ";
        // line 350
        if ((array_key_exists("category", $context) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["category"] ?? null)) > 0))) {
            // line 351
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["category"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                // line 352
                yield "                ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", true, true, false, 352) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", false, false, false, 352)) > 0))) {
                    // line 353
                    yield "                    ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", false, false, false, 353));
                    foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                        // line 354
                        yield "                        ";
                        $context["child_id"] = (CoreExtension::getAttribute($this->env, $this->source, $context["child"], "id", [], "any", false, false, false, 354) . "");
                        // line 355
                        yield "                        ";
                        $context["on"] = (($context["current_cid"] ?? null) == ($context["child_id"] ?? null));
                        // line 356
                        yield "                        <a href=\"/?cid=";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["child"], "id", [], "any", false, false, false, 356), "html", null, true);
                        yield "\"
                           class=\"";
                        // line 357
                        yield ((($context["on"] ?? null)) ? ("is-on") : (""));
                        yield "\"
                           ";
                        // line 358
                        if (($context["on"] ?? null)) {
                            yield "style=\"background:linear-gradient(135deg,#5b21b6,#7c3aed)!important;color:#fff!important;font-weight:700!important;\"";
                        }
                        yield ">
                            ";
                        // line 359
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["child"], "name", [], "any", false, false, false, 359), "html", null, true);
                        yield "
                        </a>
                    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 362
                    yield "                ";
                } else {
                    // line 363
                    yield "                    ";
                    $context["cid"] = (CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 363) . "");
                    // line 364
                    yield "                    ";
                    $context["on"] = (($context["current_cid"] ?? null) == ($context["cid"] ?? null));
                    // line 365
                    yield "                    <a href=\"/?cid=";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 365), "html", null, true);
                    yield "\"
                       class=\"";
                    // line 366
                    yield ((($context["on"] ?? null)) ? ("is-on") : (""));
                    yield "\"
                       ";
                    // line 367
                    if (($context["on"] ?? null)) {
                        yield "style=\"background:linear-gradient(135deg,#5b21b6,#7c3aed)!important;color:#fff!important;font-weight:700!important;\"";
                    }
                    yield ">
                        ";
                    // line 368
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "name", [], "any", false, false, false, 368), "html", null, true);
                    yield "
                    </a>
                ";
                }
                // line 371
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 372
            yield "        ";
        }
        // line 373
        yield "    </nav>

    <div class=\"tgks-layout\">
        <aside class=\"tgks-sidebar\">
            <div class=\"tgks-side-title\">CATALOG</div>
            <nav class=\"tgks-cat-nav\">
                ";
        // line 379
        $context["home_on"] = (($context["current_cid"] ?? null) == "0");
        // line 380
        yield "                <a href=\"/\"
                   class=\"tgks-cat-item ";
        // line 381
        yield ((($context["home_on"] ?? null)) ? ("active") : (""));
        yield "\"
                   ";
        // line 382
        if (($context["home_on"] ?? null)) {
            yield "style=\"background:linear-gradient(135deg,#5b21b6,#7c3aed)!important;color:#fff!important;font-weight:700!important;border-radius:8px!important;\"";
        }
        yield ">
                    <span ";
        // line 383
        if (($context["home_on"] ?? null)) {
            yield "style=\"color:#fff!important;\"";
        }
        yield ">推荐</span>
                </a>
                ";
        // line 385
        if ((array_key_exists("category", $context) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["category"] ?? null)) > 0))) {
            // line 386
            yield "                    ";
            yield CoreExtension::callMacro($macros["_self"], "macro_cat_tree", [($context["category"] ?? null), ($context["current_cid"] ?? null)], 386, $context, $this->getSourceContext());
            yield "
                ";
        }
        // line 388
        yield "            </nav>
        </aside>

        <section class=\"tgks-content\">
            <div class=\"tgks-page-head\">
                <div class=\"tgks-breadcrumb\">
                    Shop ·
                    ";
        // line 395
        if (($context["keywords"] ?? null)) {
            // line 396
            yield "                        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("搜索"), "html", null, true);
            yield "：";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["keywords"] ?? null), "html", null, true);
            yield "
                    ";
        } else {
            // line 398
            yield "                        推荐
                    ";
        }
        // line 400
        yield "                </div>
                <h1 class=\"tgks-h1\">
                    ";
        // line 402
        if (($context["keywords"] ?? null)) {
            // line 403
            yield "                        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("搜索结果"), "html", null, true);
            yield "
                    ";
        } else {
            // line 405
            yield "                        推荐
                    ";
        }
        // line 407
        yield "                </h1>
                <p class=\"tgks-sub\">花儿 @huaer11</p>
            </div>

            ";
        // line 411
        if (Twig\Extension\CoreExtension::testEmpty(($context["items"] ?? null))) {
            // line 412
            yield "                <div class=\"tgks-empty\">
                    <div class=\"tgks-empty-icon\">):</div>
                    <div>";
            // line 414
            yield $this->extensions['App\View\Helper']->i18n("没有找到你想要的商品");
            yield "</div>
                </div>
            ";
        } else {
            // line 417
            yield "                <div class=\"tgks-list\" id=\"tgks-product-list\">
                    ";
            // line 418
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
                // line 419
                yield "                        <a href=\"/item?id=";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "id", [], "any", false, false, false, 419), "html", null, true);
                yield "\"
                           class=\"tgks-list-item ";
                // line 420
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["m"], "stock", [], "any", false, false, false, 420) <= 0)) ? ("is-soldout") : (""));
                yield "\">
                            <img class=\"tgks-list-icon\" src=\"";
                // line 421
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "thumb_url", [], "any", false, false, false, 421), "html", null, true);
                yield "\" alt=\"\">
                            <div class=\"tgks-list-body\">
                                <div class=\"tgks-list-title\">";
                // line 423
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, false, 423));
                yield "</div>
                                <div class=\"tgks-list-meta\">
                                    <span>";
                // line 425
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("库存"), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "stock", [], "any", false, false, false, 425), "html", null, true);
                yield "</span>
                                    <span>";
                // line 426
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->i18n("已售"), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sold", [], "any", false, false, false, 426), "html", null, true);
                yield "</span>
                                </div>
                            </div>
                            <div class=\"tgks-list-price\">";
                // line 429
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\View\Helper']->currency(), "html", null, true);
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "sku", [], "any", false, false, false, 429)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[0] ?? null) : null), "price", [], "any", false, false, false, 429), "html", null, true);
                yield "</div>
                        </a>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['m'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 432
            yield "                </div>
            ";
        }
        // line 434
        yield "        </section>
    </div>
</main>

<script>
(function () {
  function paintActiveCat() {
    var params = new URLSearchParams(window.location.search);
    var cid = params.get('cid');
    if (cid === null || cid === '' || cid === undefined) cid = '0';
    cid = String(cid);

    var links = document.querySelectorAll('.tgks-m-cats a, .tgks-cat-nav a.tgks-cat-item');
    links.forEach(function (a) {
      var href = a.getAttribute('href') || '';
      var aCid = '0';
      var m = href.match(/[?&]cid=(\\d+)/);
      if (m) aCid = m[1];
      else if (href === '/' || (href.indexOf('/?') === 0 && href.indexOf('cid=') === -1)) aCid = '0';

      if (aCid === cid) {
        a.classList.add('is-on', 'active');
        a.style.setProperty('background', 'linear-gradient(135deg, #5b21b6, #7c3aed)', 'important');
        a.style.setProperty('color', '#ffffff', 'important');
        a.style.setProperty('font-weight', '700', 'important');
        a.style.setProperty('box-shadow', '0 2px 10px rgba(91,33,182,0.45)', 'important');
        var span = a.querySelector('span');
        if (span) span.style.setProperty('color', '#ffffff', 'important');
      } else {
        a.classList.remove('is-on', 'active');
        a.style.removeProperty('background');
        a.style.removeProperty('color');
        a.style.removeProperty('font-weight');
        a.style.removeProperty('box-shadow');
        var span2 = a.querySelector('span');
        if (span2) span2.style.removeProperty('color');
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', paintActiveCat);
  } else {
    paintActiveCat();
  }
  window.addEventListener('load', paintActiveCat);
})();
</script>

";
        // line 483
        yield Twig\Extension\CoreExtension::include($this->env, $context, "Index/Footer.html");
        yield from [];
    }

    // line 12
    public function macro_cat_tree($__nodes__ = null, $__current_cid__ = null, ...$__varargs__)
    {
        $macros = $this->macros;
        $context = [
            "nodes" => $__nodes__,
            "current_cid" => $__current_cid__,
            "varargs" => $__varargs__,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 13
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["nodes"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                // line 14
                yield "        ";
                $context["cid"] = (CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 14) . "");
                // line 15
                yield "        ";
                $context["is_active"] = (($context["current_cid"] ?? null) == ($context["cid"] ?? null));
                // line 16
                yield "        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", true, true, false, 16) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", false, false, false, 16)) > 0))) {
                    // line 17
                    yield "            <div class=\"tgks-cat-group\">
                <div class=\"tgks-cat-parent\">
                    <span>";
                    // line 19
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "name", [], "any", false, false, false, 19), "html", null, true);
                    yield "</span>
                </div>
                <div class=\"tgks-cat-children\">
                    ";
                    // line 22
                    yield CoreExtension::callMacro($macros["_self"], "macro_cat_tree", [CoreExtension::getAttribute($this->env, $this->source, $context["c"], "children", [], "any", false, false, false, 22), ($context["current_cid"] ?? null)], 22, $context, $this->getSourceContext());
                    yield "
                </div>
            </div>
        ";
                } else {
                    // line 26
                    yield "            <a href=\"/?cid=";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 26), "html", null, true);
                    yield "\"
               class=\"tgks-cat-item ";
                    // line 27
                    yield ((($context["is_active"] ?? null)) ? ("active") : (""));
                    yield "\"
               ";
                    // line 28
                    if (($context["is_active"] ?? null)) {
                        yield "style=\"background:linear-gradient(135deg,#5b21b6,#7c3aed)!important;color:#fff!important;font-weight:700!important;border-radius:8px!important;\"";
                    }
                    yield ">
                <span ";
                    // line 29
                    if (($context["is_active"] ?? null)) {
                        yield "style=\"color:#fff!important;\"";
                    }
                    yield ">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "name", [], "any", false, false, false, 29), "html", null, true);
                    yield "</span>
            </a>
        ";
                }
                // line 32
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Index/Home.html";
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
        return array (  787 => 32,  777 => 29,  771 => 28,  767 => 27,  762 => 26,  755 => 22,  749 => 19,  745 => 17,  742 => 16,  739 => 15,  736 => 14,  731 => 13,  718 => 12,  713 => 483,  662 => 434,  658 => 432,  648 => 429,  640 => 426,  634 => 425,  629 => 423,  624 => 421,  620 => 420,  615 => 419,  611 => 418,  608 => 417,  602 => 414,  598 => 412,  596 => 411,  590 => 407,  586 => 405,  580 => 403,  578 => 402,  574 => 400,  570 => 398,  562 => 396,  560 => 395,  551 => 388,  545 => 386,  543 => 385,  536 => 383,  530 => 382,  526 => 381,  523 => 380,  521 => 379,  513 => 373,  510 => 372,  504 => 371,  498 => 368,  492 => 367,  488 => 366,  483 => 365,  480 => 364,  477 => 363,  474 => 362,  465 => 359,  459 => 358,  455 => 357,  450 => 356,  447 => 355,  444 => 354,  439 => 353,  436 => 352,  431 => 351,  429 => 350,  421 => 347,  417 => 346,  414 => 345,  412 => 344,  409 => 343,  406 => 341,  399 => 337,  393 => 334,  388 => 331,  386 => 330,  383 => 329,  379 => 327,  366 => 325,  362 => 324,  359 => 323,  356 => 322,  353 => 321,  65 => 34,  62 => 10,  58 => 8,  54 => 6,  52 => 5,  50 => 4,  48 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "Index/Home.html", "/www/wwwroot/mcy-shop-main/app/View/User/Index/Home.html");
    }
}
