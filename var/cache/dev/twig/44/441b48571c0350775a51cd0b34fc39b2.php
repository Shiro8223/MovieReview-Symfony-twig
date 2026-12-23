<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* base.html.twig */
class __TwigTemplate_08be13edf7ec48af38d0a7516f3bbc1a extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
            'meta_description' => [$this, 'block_meta_description'],
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
            'importmap' => [$this, 'block_importmap'],
            'hero' => [$this, 'block_hero'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" data-bs-theme=\"light\">
    <head>
        <meta charset=\"UTF-8\">
        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
        <meta name=\"description\" content=\"";
        // line 6
        yield from $this->unwrap()->yieldBlock('meta_description', $context, $blocks);
        yield "\">
        <title>";
        // line 7
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield " | ";
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 7, $this->source); })()), "html", null, true);
        yield "</title>
        <link rel=\"icon\" type=\"image/svg+xml\" href=\"";
        // line 8
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("favicon.svg"), "html", null, true);
        yield "\">
        ";
        // line 10
        yield "        <script>
            (function () {
                var t = null;
                try { t = localStorage.getItem(\x27theme\x27) || sessionStorage.getItem(\x27theme\x27); } catch (e) {}
                if (t !== \x27light\x27 && t !== \x27dark\x27) { t = matchMedia(\x27(prefers-color-scheme: dark)\x27).matches ? \x27dark\x27 : \x27light\x27; }
                document.documentElement.setAttribute(\x27data-bs-theme\x27, t);
            })();
        </script>
        ";
        // line 18
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 21
        yield "        ";
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 24
        yield "    </head>
    <body class=\"d-flex flex-column min-vh-100\">
        <a class=\"visually-hidden-focusable skip-link\" href=\"#main\">Skip to content</a>

        <header>
            <nav class=\"navbar navbar-expand-lg site-nav\" aria-label=\"Main navigation\">
                <div class=\"container\">
                    <a class=\"navbar-brand d-flex align-items-center gap-2\" href=\"";
        // line 31
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">
                        <img class=\"brand-mark\" src=\"";
        // line 32
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("favicon.svg"), "html", null, true);
        yield "\" alt=\"\" width=\"34\" height=\"34\">
                        <span class=\"fw-bold\">";
        // line 33
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 33, $this->source); })()), "html", null, true);
        yield "</span>
                    </a>
                    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#mainNav\"
                            aria-controls=\"mainNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                        <span class=\"navbar-toggler-icon\"></span>
                    </button>

                    ";
        // line 40
        $context["route"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "current_route", [], "any", true, true, false, 40) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 40, $this->source); })()), "current_route", [], "any", false, false, false, 40)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 40, $this->source); })()), "current_route", [], "any", false, false, false, 40)) : (""));
        // line 41
        yield "                    <div class=\"collapse navbar-collapse\" id=\"mainNav\">
                        <ul class=\"navbar-nav\">
                            <li class=\"nav-item\"><a class=\"nav-link ";
        // line 43
        yield (string) (((is_string($_v0 = (isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 43, $this->source); })())) && is_string($_v1 = "app_movie") && str_starts_with($_v0, $_v1))) ? ("active") : (""));
        yield "\" href=\"";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index");
        yield "\" ";
        yield (string) ((((isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 43, $this->source); })()) == "app_movie_index")) ? ("aria-current=\"page\"") : (""));
        yield ">Movies</a></li>
                            <li class=\"nav-item\"><a class=\"nav-link ";
        // line 44
        yield (string) (((is_string($_v2 = (isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 44, $this->source); })())) && is_string($_v3 = "app_director") && str_starts_with($_v2, $_v3))) ? ("active") : (""));
        yield "\" href=\"";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_index");
        yield "\" ";
        yield (string) ((((isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 44, $this->source); })()) == "app_director_index")) ? ("aria-current=\"page\"") : (""));
        yield ">Directors</a></li>
                            ";
        // line 46
        yield "                            ";
        // line 47
        yield "                            <li class=\"nav-item\"><a class=\"nav-link nav-link--cta ";
        yield (string) ((CoreExtension::inFilter((isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 47, $this->source); })()), ["app_review_write", "app_review_new"])) ? ("active") : (""));
        yield "\" href=\"";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_write");
        yield "\" ";
        yield (string) ((((isset($context["route"]) || array_key_exists("route", $context) ? $context["route"] : (function () { throw new RuntimeError('Variable "route" does not exist.', 47, $this->source); })()) == "app_review_write")) ? ("aria-current=\"page\"") : (""));
        yield ">Write a review</a></li>
                        </ul>

                        ";
        // line 55
        yield "                        <form class=\"nav-search flex-grow-1 mx-lg-4 my-2 my-lg-0\" role=\"search\" action=\"";
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index");
        yield "\" method=\"get\"
                              data-controller=\"search-suggest\" data-search-suggest-url-value=\"";
        // line 56
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_search_suggest");
        yield "\"
                              data-action=\"keydown.esc->search-suggest#close focusout->search-suggest#focusOut\">
                            <label class=\"visually-hidden\" for=\"nav-search\">Search movies, directors and actors</label>
                            <svg class=\"nav-search__icon\" aria-hidden=\"true\" viewBox=\"0 0 24 24\" width=\"18\" height=\"18\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.2\" stroke-linecap=\"square\"><circle cx=\"10.5\" cy=\"10.5\" r=\"6.5\"/><path d=\"m15.5 15.5 5 5\"/></svg>
                            <input id=\"nav-search\" class=\"nav-search__input\" type=\"search\" name=\"q\" placeholder=\"Search films, directors, actors…\"
                                   value=\"";
        // line 61
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 61, $this->source); })()), "request", [], "any", false, false, false, 61), "query", [], "any", false, false, false, 61), "get", ["q"], "method", false, false, false, 61), "html", null, true);
        yield "\" autocomplete=\"off\"
                                   role=\"combobox\" aria-autocomplete=\"list\" aria-expanded=\"false\" aria-controls=\"nav-search-panel\"
                                   data-search-suggest-target=\"input\"
                                   data-action=\"focus->search-suggest#open input->search-suggest#type keydown->search-suggest#navigate\">
                            <div id=\"nav-search-panel\" class=\"nav-search__panel\" hidden data-search-suggest-target=\"panel\">
                                <p class=\"nav-search__label\" id=\"nav-search-tags-label\">Narrow by genre</p>
                                <div class=\"nav-search__tags\" role=\"group\" aria-labelledby=\"nav-search-tags-label\" data-search-suggest-target=\"tags\"></div>
                                <p class=\"nav-search__label\" id=\"nav-search-results-label\">Suggestions</p>
                                <ul class=\"suggest-list\" role=\"listbox\" id=\"nav-search-listbox\" aria-labelledby=\"nav-search-results-label\" data-search-suggest-target=\"list\">
                                    <li class=\"suggest-list__empty\" role=\"presentation\">Start typing a title or a name.</li>
                                </ul>
                                <div class=\"visually-hidden\" role=\"status\" aria-live=\"polite\" data-search-suggest-target=\"status\"></div>
                                <button type=\"submit\" class=\"btn btn-warning btn-sm w-100 mt-2\">Search all movies</button>
                            </div>
                        </form>

                        <ul class=\"navbar-nav align-items-lg-center\">
                            ";
        // line 78
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 78, $this->source); })()), "user", [], "any", false, false, false, 78)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 79
            yield "                                <li class=\"nav-item dropdown\">
                                    <a class=\"nav-link dropdown-toggle d-flex align-items-center gap-2\" href=\"#\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                                        ";
            // line 81
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 81, $this->source); })()), "user", [], "any", false, false, false, 81), "size" => 28]);
            yield "
                                        <span>";
            // line 82
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 82, $this->source); })()), "user", [], "any", false, false, false, 82), "displayName", [], "any", false, false, false, 82), "html", null, true);
            yield "</span>
                                        ";
            // line 83
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge text-bg-danger\">Admin</span>
                                        ";
            } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_MODERATOR")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 84
                yield "<span class=\"badge text-bg-warning\">Mod</span>";
            }
            // line 85
            yield "                                    </a>
                                    <ul class=\"dropdown-menu dropdown-menu-end\" data-controller=\"theme\">
                                        <li><a class=\"dropdown-item\" href=\"";
            // line 87
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile");
            yield "\">My reviews</a></li>
                                        <li><a class=\"dropdown-item\" href=\"";
            // line 88
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile_edit");
            yield "\">Edit profile</a></li>
                                        ";
            // line 89
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_MODERATOR")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 90
                yield "                                            <li><hr class=\"dropdown-divider\"></li>
                                            ";
                // line 91
                $context["reported_count"] = $this->env->getRuntime('App\Twig\ModerationRuntime')->reportedCount();
                // line 92
                yield "                                            <li><a class=\"dropdown-item d-flex justify-content-between align-items-center gap-3\" href=\"";
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_index");
                yield "\">Moderation queue
                                                ";
                // line 93
                if ((($tmp = (isset($context["reported_count"]) || array_key_exists("reported_count", $context) ? $context["reported_count"] : (function () { throw new RuntimeError('Variable "reported_count" does not exist.', 93, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<span class=\"badge text-bg-danger\">";
                    yield (string) $this->escaper->escape((isset($context["reported_count"]) || array_key_exists("reported_count", $context) ? $context["reported_count"] : (function () { throw new RuntimeError('Variable "reported_count" does not exist.', 93, $this->source); })()), "html", null, true);
                    yield "<span class=\"visually-hidden\"> reported reviews</span></span>";
                }
                yield "</a></li>
                                        ";
            }
            // line 95
            yield "                                        ";
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 96
                yield "                                            <li><a class=\"dropdown-item\" href=\"";
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
                yield "\">Manage users</a></li>
                                        ";
            }
            // line 98
            yield "                                        <li><hr class=\"dropdown-divider\"></li>
                                        <li><h6 class=\"dropdown-header theme-heading\" id=\"theme-heading\">Site colour</h6></li>
                                        ";
            // line 100
            yield (string) $this->getMacroNamespace()->call("theme_options", ["dropdown-item theme-option"], $context, 100, $this->source);
            yield "
                                        <li><hr class=\"dropdown-divider\"></li>
                                        <li><a class=\"dropdown-item\" href=\"";
            // line 102
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\LogoutUrlExtension']->getLogoutPath(), "html", null, true);
            yield "\">Log out</a></li>
                                    </ul>
                                </li>
                            ";
        } else {
            // line 106
            yield "                                ";
            // line 107
            yield "                                <li class=\"nav-item\">
                                    <button type=\"button\" class=\"btn nav-link theme-toggle px-2\" data-controller=\"theme\" data-theme-target=\"toggle\"
                                            data-action=\"theme#toggle\" aria-pressed=\"false\" title=\"Switch to dark mode\">
                                        <span aria-hidden=\"true\" data-icon>☾</span><span class=\"visually-hidden\">Dark mode</span>
                                    </button>
                                </li>
                                <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
            // line 113
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\">Log in</a></li>
                                <li class=\"nav-item\"><a class=\"btn btn-warning btn-sm ms-lg-2\" href=\"";
            // line 114
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\">Join free</a></li>
                            ";
        }
        // line 116
        yield "                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main id=\"main\" class=\"flex-grow-1\" tabindex=\"-1\">
            ";
        // line 123
        yield from $this->unwrap()->yieldBlock('hero', $context, $blocks);
        // line 124
        yield "            <div class=\"container py-4\">
                ";
        // line 125
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_flash.html.twig");
        yield "
                ";
        // line 126
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 127
        yield "            </div>
        </main>

        <footer class=\"site-footer py-4 mt-5\">
            <div class=\"container d-flex flex-column flex-md-row justify-content-between gap-2 small\">
                <span>&copy; ";
        // line 132
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 132, $this->source); })()), "html", null, true);
        yield " &middot; Built with Symfony ";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::constant("Symfony\\Component\\HttpKernel\\Kernel::VERSION"), "html", null, true);
        yield "</span>
                <span>Ratings use a Bayesian weighted average so a single review can\x27t top the charts.</span>
                <span><a href=\"";
        // line 134
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
        yield "\">Terms &amp; privacy</a></span>
            </div>
        </footer>

        ";
        // line 142
        yield "        ";
        if ((null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 142, $this->source); })()), "request", [], "any", false, false, false, 142), "cookies", [], "any", false, false, false, 142), "get", ["cc_consent"], "method", false, false, false, 142))) {
            // line 143
            yield "            <form class=\"cookie-banner\" method=\"post\" action=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cookie_consent");
            yield "\" aria-labelledby=\"cookie-banner-title\"
                  data-controller=\"cookie-consent\" data-action=\"submit->cookie-consent#choose\">
                <div class=\"container cookie-banner__inner\">
                    <div>
                        <h2 id=\"cookie-banner-title\" class=\"h6 mb-1\">Cookies on ";
            // line 147
            yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 147, $this->source); })()), "html", null, true);
            yield "</h2>
                        <p class=\"small mb-0\">We use essential cookies to keep you signed in and secure. With your permission we also remember your site colour on this device.
                            <a href=\"";
            // line 149
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
            yield "#cookies\">How we use cookies</a></p>
                    </div>
                    <input type=\"hidden\" name=\"redirect\" value=\"";
            // line 151
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 151, $this->source); })()), "request", [], "any", false, false, false, 151), "requestUri", [], "any", false, false, false, 151), "html", null, true);
            yield "\">
                    <div class=\"cookie-banner__actions\">
                        <button type=\"submit\" name=\"choice\" value=\"essential\" class=\"btn btn-light\">Essential only</button>
                        <button type=\"submit\" name=\"choice\" value=\"all\" class=\"btn btn-warning\">Accept all</button>
                    </div>
                </div>
            </form>
        ";
        }
        // line 159
        yield "    </body>
</html>

";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_description(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 6, $this->source); })()), "html", null, true);
        yield ": honest movie reviews from real film fans.";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Movie reviews";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 18
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 19
        yield "            <link rel=\"stylesheet\" href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("bundles/awdrating/rating.css"), "html", null, true);
        yield "\">
        ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 22
        yield "            ";
        yield from $this->unwrap()->yieldBlock('importmap', $context, $blocks);
        // line 23
        yield "        ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_importmap(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "importmap"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "importmap"));

        yield (string) $this->env->getRuntime('Symfony\Bridge\Twig\Extension\ImportMapRuntime')->importmap("app");
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 123
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_hero(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "hero"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "hero"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 126
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "theme_options" => new \Twig\TwigMacro("theme_options", function ($class = null, ...$varargs): string|Markup {
                // line 162
                $macros = $this->macros;
                $context = [
                    "class" => $class,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "theme_options"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "theme_options"));

                    // line 163
                    yield "    ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(["system" => "System default", "light" => "Light", "dark" => "Dark"]);
                    foreach ($context['_seq'] as $context["mode"] => $context["label"]) {
                        // line 164
                        yield "        <li><button type=\"button\" class=\"";
                        yield (string) $this->escaper->escape((isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 164, $this->source); })()), "html", null, true);
                        yield "\" role=\"menuitemradio\" aria-checked=\"false\"
                    data-theme-target=\"option\" data-action=\"theme#choose\" data-theme-mode-param=\"";
                        // line 165
                        yield (string) $this->escaper->escape($context["mode"], "html", null, true);
                        yield "\">
            <span>";
                        // line 166
                        yield (string) $this->escaper->escape($context["label"], "html", null, true);
                        yield "</span><span class=\"theme-option__check\" aria-hidden=\"true\">✓</span>
        </button></li>
    ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['mode'], $context['label'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["class" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  581 => 166,  577 => 165,  572 => 164,  567 => 163,  551 => 162,  525 => 126,  503 => 123,  480 => 22,  469 => 23,  466 => 22,  453 => 21,  439 => 19,  426 => 18,  403 => 7,  379 => 6,  365 => 159,  354 => 151,  349 => 149,  344 => 147,  336 => 143,  333 => 142,  326 => 134,  317 => 132,  310 => 127,  308 => 126,  304 => 125,  301 => 124,  299 => 123,  290 => 116,  285 => 114,  281 => 113,  273 => 107,  271 => 106,  264 => 102,  259 => 100,  255 => 98,  249 => 96,  246 => 95,  237 => 93,  232 => 92,  230 => 91,  227 => 90,  225 => 89,  221 => 88,  217 => 87,  213 => 85,  210 => 84,  205 => 83,  201 => 82,  197 => 81,  193 => 79,  191 => 78,  171 => 61,  163 => 56,  158 => 55,  147 => 47,  145 => 46,  137 => 44,  129 => 43,  125 => 41,  123 => 40,  113 => 33,  109 => 32,  105 => 31,  96 => 24,  93 => 21,  91 => 18,  81 => 10,  77 => 8,  71 => 7,  67 => 6,  60 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\" data-bs-theme=\"light\">
    <head>
        <meta charset=\"UTF-8\">
        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
        <meta name=\"description\" content=\"{% block meta_description %}{{ site_name }}: honest movie reviews from real film fans.{% endblock %}\">
        <title>{% block title %}Movie reviews{% endblock %} | {{ site_name }}</title>
        <link rel=\"icon\" type=\"image/svg+xml\" href=\"{{ asset(\x27favicon.svg\x27) }}\">
        {# Apply the saved site colour before first paint (avoids a white flash in dark mode). No saved choice = system default. #}
        <script>
            (function () {
                var t = null;
                try { t = localStorage.getItem(\x27theme\x27) || sessionStorage.getItem(\x27theme\x27); } catch (e) {}
                if (t !== \x27light\x27 && t !== \x27dark\x27) { t = matchMedia(\x27(prefers-color-scheme: dark)\x27).matches ? \x27dark\x27 : \x27light\x27; }
                document.documentElement.setAttribute(\x27data-bs-theme\x27, t);
            })();
        </script>
        {% block stylesheets %}
            <link rel=\"stylesheet\" href=\"{{ asset(\x27bundles/awdrating/rating.css\x27) }}\">
        {% endblock %}
        {% block javascripts %}
            {% block importmap %}{{ importmap(\x27app\x27) }}{% endblock %}
        {% endblock %}
    </head>
    <body class=\"d-flex flex-column min-vh-100\">
        <a class=\"visually-hidden-focusable skip-link\" href=\"#main\">Skip to content</a>

        <header>
            <nav class=\"navbar navbar-expand-lg site-nav\" aria-label=\"Main navigation\">
                <div class=\"container\">
                    <a class=\"navbar-brand d-flex align-items-center gap-2\" href=\"{{ path(\x27app_home\x27) }}\">
                        <img class=\"brand-mark\" src=\"{{ asset(\x27favicon.svg\x27) }}\" alt=\"\" width=\"34\" height=\"34\">
                        <span class=\"fw-bold\">{{ site_name }}</span>
                    </a>
                    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#mainNav\"
                            aria-controls=\"mainNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                        <span class=\"navbar-toggler-icon\"></span>
                    </button>

                    {% set route = app.current_route ?? \x27\x27 %}
                    <div class=\"collapse navbar-collapse\" id=\"mainNav\">
                        <ul class=\"navbar-nav\">
                            <li class=\"nav-item\"><a class=\"nav-link {{ route starts with \x27app_movie\x27 ? \x27active\x27 }}\" href=\"{{ path(\x27app_movie_index\x27) }}\" {{ route == \x27app_movie_index\x27 ? \x27aria-current=\"page\"\x27 }}>Movies</a></li>
                            <li class=\"nav-item\"><a class=\"nav-link {{ route starts with \x27app_director\x27 ? \x27active\x27 }}\" href=\"{{ path(\x27app_director_index\x27) }}\" {{ route == \x27app_director_index\x27 ? \x27aria-current=\"page\"\x27 }}>Directors</a></li>
                            {# Latest reviews lives on the home page (\"Read all reviews\"), not in the main navigation. #}
                            {# The core action, offered to everyone (visitors are asked to log in first, then come straight back). #}
                            <li class=\"nav-item\"><a class=\"nav-link nav-link--cta {{ route in [\x27app_review_write\x27, \x27app_review_new\x27] ? \x27active\x27 }}\" href=\"{{ path(\x27app_review_write\x27) }}\" {{ route == \x27app_review_write\x27 ? \x27aria-current=\"page\"\x27 }}>Write a review</a></li>
                        </ul>

                        {#
                            Search with suggestions: focusing the box opens a panel of genre tags (toggle to narrow the
                            search) and, as you type, matching films, directors and actors from /search/suggest.
                            ARIA combobox pattern (arrow keys, Enter, Escape). Without JavaScript it is a plain search form.
                        #}
                        <form class=\"nav-search flex-grow-1 mx-lg-4 my-2 my-lg-0\" role=\"search\" action=\"{{ path(\x27app_movie_index\x27) }}\" method=\"get\"
                              data-controller=\"search-suggest\" data-search-suggest-url-value=\"{{ path(\x27app_search_suggest\x27) }}\"
                              data-action=\"keydown.esc->search-suggest#close focusout->search-suggest#focusOut\">
                            <label class=\"visually-hidden\" for=\"nav-search\">Search movies, directors and actors</label>
                            <svg class=\"nav-search__icon\" aria-hidden=\"true\" viewBox=\"0 0 24 24\" width=\"18\" height=\"18\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2.2\" stroke-linecap=\"square\"><circle cx=\"10.5\" cy=\"10.5\" r=\"6.5\"/><path d=\"m15.5 15.5 5 5\"/></svg>
                            <input id=\"nav-search\" class=\"nav-search__input\" type=\"search\" name=\"q\" placeholder=\"Search films, directors, actors…\"
                                   value=\"{{ app.request.query.get(\x27q\x27) }}\" autocomplete=\"off\"
                                   role=\"combobox\" aria-autocomplete=\"list\" aria-expanded=\"false\" aria-controls=\"nav-search-panel\"
                                   data-search-suggest-target=\"input\"
                                   data-action=\"focus->search-suggest#open input->search-suggest#type keydown->search-suggest#navigate\">
                            <div id=\"nav-search-panel\" class=\"nav-search__panel\" hidden data-search-suggest-target=\"panel\">
                                <p class=\"nav-search__label\" id=\"nav-search-tags-label\">Narrow by genre</p>
                                <div class=\"nav-search__tags\" role=\"group\" aria-labelledby=\"nav-search-tags-label\" data-search-suggest-target=\"tags\"></div>
                                <p class=\"nav-search__label\" id=\"nav-search-results-label\">Suggestions</p>
                                <ul class=\"suggest-list\" role=\"listbox\" id=\"nav-search-listbox\" aria-labelledby=\"nav-search-results-label\" data-search-suggest-target=\"list\">
                                    <li class=\"suggest-list__empty\" role=\"presentation\">Start typing a title or a name.</li>
                                </ul>
                                <div class=\"visually-hidden\" role=\"status\" aria-live=\"polite\" data-search-suggest-target=\"status\"></div>
                                <button type=\"submit\" class=\"btn btn-warning btn-sm w-100 mt-2\">Search all movies</button>
                            </div>
                        </form>

                        <ul class=\"navbar-nav align-items-lg-center\">
                            {% if app.user %}
                                <li class=\"nav-item dropdown\">
                                    <a class=\"nav-link dropdown-toggle d-flex align-items-center gap-2\" href=\"#\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                                        {{ include(\x27_partials/_avatar.html.twig\x27, {user: app.user, size: 28}) }}
                                        <span>{{ app.user.displayName }}</span>
                                        {% if is_granted(\x27ROLE_ADMIN\x27) %}<span class=\"badge text-bg-danger\">Admin</span>
                                        {% elseif is_granted(\x27ROLE_MODERATOR\x27) %}<span class=\"badge text-bg-warning\">Mod</span>{% endif %}
                                    </a>
                                    <ul class=\"dropdown-menu dropdown-menu-end\" data-controller=\"theme\">
                                        <li><a class=\"dropdown-item\" href=\"{{ path(\x27app_profile\x27) }}\">My reviews</a></li>
                                        <li><a class=\"dropdown-item\" href=\"{{ path(\x27app_profile_edit\x27) }}\">Edit profile</a></li>
                                        {% if is_granted(\x27ROLE_MODERATOR\x27) %}
                                            <li><hr class=\"dropdown-divider\"></li>
                                            {% set reported_count = moderation_reported_count() %}
                                            <li><a class=\"dropdown-item d-flex justify-content-between align-items-center gap-3\" href=\"{{ path(\x27app_moderation_index\x27) }}\">Moderation queue
                                                {% if reported_count %}<span class=\"badge text-bg-danger\">{{ reported_count }}<span class=\"visually-hidden\"> reported reviews</span></span>{% endif %}</a></li>
                                        {% endif %}
                                        {% if is_granted(\x27ROLE_ADMIN\x27) %}
                                            <li><a class=\"dropdown-item\" href=\"{{ path(\x27app_admin_users\x27) }}\">Manage users</a></li>
                                        {% endif %}
                                        <li><hr class=\"dropdown-divider\"></li>
                                        <li><h6 class=\"dropdown-header theme-heading\" id=\"theme-heading\">Site colour</h6></li>
                                        {{ _self.theme_options(\x27dropdown-item theme-option\x27) }}
                                        <li><hr class=\"dropdown-divider\"></li>
                                        <li><a class=\"dropdown-item\" href=\"{{ logout_path() }}\">Log out</a></li>
                                    </ul>
                                </li>
                            {% else %}
                                {# Visitors get a one-click light/dark toggle; members choose System/Light/Dark in their profile menu. #}
                                <li class=\"nav-item\">
                                    <button type=\"button\" class=\"btn nav-link theme-toggle px-2\" data-controller=\"theme\" data-theme-target=\"toggle\"
                                            data-action=\"theme#toggle\" aria-pressed=\"false\" title=\"Switch to dark mode\">
                                        <span aria-hidden=\"true\" data-icon>☾</span><span class=\"visually-hidden\">Dark mode</span>
                                    </button>
                                </li>
                                <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path(\x27app_login\x27) }}\">Log in</a></li>
                                <li class=\"nav-item\"><a class=\"btn btn-warning btn-sm ms-lg-2\" href=\"{{ path(\x27app_register\x27) }}\">Join free</a></li>
                            {% endif %}
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main id=\"main\" class=\"flex-grow-1\" tabindex=\"-1\">
            {% block hero %}{% endblock %}
            <div class=\"container py-4\">
                {{ include(\x27_partials/_flash.html.twig\x27) }}
                {% block body %}{% endblock %}
            </div>
        </main>

        <footer class=\"site-footer py-4 mt-5\">
            <div class=\"container d-flex flex-column flex-md-row justify-content-between gap-2 small\">
                <span>&copy; {{ \x27now\x27|date(\x27Y\x27) }} {{ site_name }} &middot; Built with Symfony {{ constant(\x27Symfony\\\\Component\\\\HttpKernel\\\\Kernel::VERSION\x27) }}</span>
                <span>Ratings use a Bayesian weighted average so a single review can\x27t top the charts.</span>
                <span><a href=\"{{ path(\x27app_terms\x27) }}\">Terms &amp; privacy</a></span>
            </div>
        </footer>

        {#
            Cookie notice. Shown until the visitor chooses; \"Essential only\" is as easy as \"Accept all\" (ICO guidance).
            Works without JavaScript (POST /cookies/consent); cookie_consent_controller.js does it in place.
        #}
        {% if app.request.cookies.get(\x27cc_consent\x27) is null %}
            <form class=\"cookie-banner\" method=\"post\" action=\"{{ path(\x27app_cookie_consent\x27) }}\" aria-labelledby=\"cookie-banner-title\"
                  data-controller=\"cookie-consent\" data-action=\"submit->cookie-consent#choose\">
                <div class=\"container cookie-banner__inner\">
                    <div>
                        <h2 id=\"cookie-banner-title\" class=\"h6 mb-1\">Cookies on {{ site_name }}</h2>
                        <p class=\"small mb-0\">We use essential cookies to keep you signed in and secure. With your permission we also remember your site colour on this device.
                            <a href=\"{{ path(\x27app_terms\x27) }}#cookies\">How we use cookies</a></p>
                    </div>
                    <input type=\"hidden\" name=\"redirect\" value=\"{{ app.request.requestUri }}\">
                    <div class=\"cookie-banner__actions\">
                        <button type=\"submit\" name=\"choice\" value=\"essential\" class=\"btn btn-light\">Essential only</button>
                        <button type=\"submit\" name=\"choice\" value=\"all\" class=\"btn btn-warning\">Accept all</button>
                    </div>
                </div>
            </form>
        {% endif %}
    </body>
</html>

{% macro theme_options(class) %}
    {% for mode, label in {system: \x27System default\x27, light: \x27Light\x27, dark: \x27Dark\x27} %}
        <li><button type=\"button\" class=\"{{ class }}\" role=\"menuitemradio\" aria-checked=\"false\"
                    data-theme-target=\"option\" data-action=\"theme#choose\" data-theme-mode-param=\"{{ mode }}\">
            <span>{{ label }}</span><span class=\"theme-option__check\" aria-hidden=\"true\">✓</span>
        </button></li>
    {% endfor %}
{% endmacro %}
", "base.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\base.html.twig");
    }
}
