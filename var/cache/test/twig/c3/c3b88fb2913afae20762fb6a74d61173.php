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

/* profile/show.html.twig */
class __TwigTemplate_2fc54d6c15efa1ea006dbc8efde421c4 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/show.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield (string) (((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 3, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("My activity") : ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 3, $this->source); })()), "displayName", [], "any", false, false, false, 3), "html", null, true)));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 5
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

        // line 6
        yield "    <section class=\"profile-header d-flex flex-wrap align-items-center gap-3 mb-3\">
        ";
        // line 7
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 7, $this->source); })()), "size" => 72]);
        yield "
        <div class=\"flex-grow-1\">
            <h1 class=\"h3 mb-1\">";
        // line 9
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 9, $this->source); })()), "displayName", [], "any", false, false, false, 9), "html", null, true);
        yield "
                ";
        // line 10
        if (CoreExtension::inFilter("ROLE_ADMIN", CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 10, $this->source); })()), "roles", [], "any", false, false, false, 10))) {
            yield "<span class=\"badge text-bg-danger align-middle fs-6\">Admin</span>
                ";
        } elseif (CoreExtension::inFilter("ROLE_MODERATOR", CoreExtension::getAttribute($this->env, $this->source,         // line 11
(isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 11, $this->source); })()), "roles", [], "any", false, false, false, 11))) {
            yield "<span class=\"badge text-bg-warning align-middle fs-6\">Moderator</span>";
        }
        // line 12
        yield "            </h1>
            <ul class=\"profile-stats list-unstyled small mb-0\">
                <li>Member since ";
        // line 14
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 14, $this->source); })()), "createdAt", [], "any", false, false, false, 14), "F Y"), "html", null, true);
        yield "</li>
                <li><strong>";
        // line 15
        yield (string) $this->escaper->escape((isset($context["review_count"]) || array_key_exists("review_count", $context) ? $context["review_count"] : (function () { throw new RuntimeError('Variable "review_count" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "</strong> film ";
        yield (string) ((((isset($context["review_count"]) || array_key_exists("review_count", $context) ? $context["review_count"] : (function () { throw new RuntimeError('Variable "review_count" does not exist.', 15, $this->source); })()) == 1)) ? ("review") : ("reviews"));
        yield "</li>
                <li><strong>";
        // line 16
        yield (string) $this->escaper->escape((isset($context["director_review_count"]) || array_key_exists("director_review_count", $context) ? $context["director_review_count"] : (function () { throw new RuntimeError('Variable "director_review_count" does not exist.', 16, $this->source); })()), "html", null, true);
        yield "</strong> director ";
        yield (string) ((((isset($context["director_review_count"]) || array_key_exists("director_review_count", $context) ? $context["director_review_count"] : (function () { throw new RuntimeError('Variable "director_review_count" does not exist.', 16, $this->source); })()) == 1)) ? ("review") : ("reviews"));
        yield "</li>
                ";
        // line 17
        if ((($tmp = (isset($context["show_all_watched"]) || array_key_exists("show_all_watched", $context) ? $context["show_all_watched"] : (function () { throw new RuntimeError('Variable "show_all_watched" does not exist.', 17, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<li><strong>";
            yield (string) $this->escaper->escape((isset($context["watched_count"]) || array_key_exists("watched_count", $context) ? $context["watched_count"] : (function () { throw new RuntimeError('Variable "watched_count" does not exist.', 17, $this->source); })()), "html", null, true);
            yield "</strong> watched</li>";
        }
        // line 18
        yield "            </ul>
            ";
        // line 19
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 19, $this->source); })()), "bio", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<p class=\"mb-0 mt-1\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 19, $this->source); })()), "bio", [], "any", false, false, false, 19), "html", null, true);
            yield "</p>";
        }
        // line 20
        yield "        </div>
        ";
        // line 21
        if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 21, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile_edit");
            yield "\" class=\"btn btn-outline-secondary btn-sm\">Edit profile</a>";
        }
        // line 22
        yield "    </section>

    ";
        // line 25
        yield "    <div id=\"watched\" class=\"timeline-bar\">
        <ul class=\"nav nav-pills small\" aria-label=\"Show on the timeline\">
            ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::constant("App\\Service\\ProfileTimeline::FILTERS"));
        foreach ($context['_seq'] as $context["label"] => $context["f"]) {
            // line 28
            yield "                <li class=\"nav-item\"><a class=\"nav-link ";
            yield (string) ((($context["f"] == (isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 28, $this->source); })()))) ? ("active") : (""));
            yield "\" ";
            yield (string) ((($context["f"] == (isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 28, $this->source); })()))) ? ("aria-current=\"page\"") : (""));
            yield "
                    href=\"";
            // line 29
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 29, $this->source); })()), "request", [], "any", false, false, false, 29), "attributes", [], "any", false, false, false, 29), "get", ["_route"], "method", false, false, false, 29) == "app_profile")) ? ($this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile", ["show" => $context["f"]]), "html", null, true)) : ($this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_member_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 29, $this->source); })()), "id", [], "any", false, false, false, 29), "show" => $context["f"]]), "html", null, true)));
            yield "\">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</a></li>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['f'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 31
        yield "        </ul>
        ";
        // line 32
        if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 32, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 33
            yield "            <form method=\"post\" action=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile_watched_visibility");
            yield "\" class=\"watched-visibility\" data-controller=\"autosubmit\">
                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 34
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("watched-visibility"), "html", null, true);
            yield "\">
                <input type=\"hidden\" name=\"public\" value=\"0\">
                <div class=\"form-check form-switch mb-0\">
                    <input class=\"form-check-input\" type=\"checkbox\" role=\"switch\" id=\"watched-public\" name=\"public\" value=\"1\"
                           ";
            // line 38
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 38, $this->source); })()), "watchedPublic", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("checked") : (""));
            yield " data-action=\"change->autosubmit#submit\" aria-describedby=\"watched-public-help\">
                    <label class=\"form-check-label small\" for=\"watched-public\">Show films I watched publicly</label>
                </div>
                <div id=\"watched-public-help\" class=\"visually-hidden\">Currently ";
            // line 41
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 41, $this->source); })()), "watchedPublic", [], "any", false, false, false, 41)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("public") : ("private"));
            yield ". Your reviews are public either way.</div>
                <noscript><button type=\"submit\" class=\"btn btn-sm btn-quiet\">Save</button></noscript>
            </form>
        ";
        } elseif ( !(($tmp =         // line 44
(isset($context["show_all_watched"]) || array_key_exists("show_all_watched", $context) ? $context["show_all_watched"] : (function () { throw new RuntimeError('Variable "show_all_watched" does not exist.', 44, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "            <span class=\"small text-body-secondary\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["member"]) || array_key_exists("member", $context) ? $context["member"] : (function () { throw new RuntimeError('Variable "member" does not exist.', 45, $this->source); })()), "displayName", [], "any", false, false, false, 45), "html", null, true);
            yield " keeps their watched list private.</span>
        ";
        }
        // line 47
        yield "    </div>

    <section class=\"timeline\" aria-label=\"Activity timeline\">
        ";
        // line 50
        $context["month"] = null;
        // line 51
        yield "        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["entries"]) || array_key_exists("entries", $context) ? $context["entries"] : (function () { throw new RuntimeError('Variable "entries" does not exist.', 51, $this->source); })()));
        $context['_iterated'] = false;
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["entry"]) {
            // line 52
            yield "            ";
            $context["entry_month"] = $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "date", [], "any", false, false, false, 52), "F Y");
            // line 53
            yield "            ";
            if (((isset($context["entry_month"]) || array_key_exists("entry_month", $context) ? $context["entry_month"] : (function () { throw new RuntimeError('Variable "entry_month" does not exist.', 53, $this->source); })()) != (isset($context["month"]) || array_key_exists("month", $context) ? $context["month"] : (function () { throw new RuntimeError('Variable "month" does not exist.', 53, $this->source); })()))) {
                // line 54
                yield "                ";
                if ( !(null === (isset($context["month"]) || array_key_exists("month", $context) ? $context["month"] : (function () { throw new RuntimeError('Variable "month" does not exist.', 54, $this->source); })()))) {
                    yield "</ol>";
                }
                // line 55
                yield "                <h2 class=\"timeline__month\">";
                yield (string) $this->escaper->escape((isset($context["entry_month"]) || array_key_exists("entry_month", $context) ? $context["entry_month"] : (function () { throw new RuntimeError('Variable "entry_month" does not exist.', 55, $this->source); })()), "html", null, true);
                yield "</h2>
                <ol class=\"timeline__list list-unstyled\">
                ";
                // line 57
                $context["month"] = (isset($context["entry_month"]) || array_key_exists("entry_month", $context) ? $context["entry_month"] : (function () { throw new RuntimeError('Variable "entry_month" does not exist.', 57, $this->source); })());
                // line 58
                yield "            ";
            }
            // line 59
            yield "
            <li class=\"tl-entry tl-entry--";
            // line 60
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "type", [], "any", false, false, false, 60), ["_" => "-"]), "html", null, true);
            yield "\">
                <time class=\"tl-entry__date\" datetime=\"";
            // line 61
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "date", [], "any", false, false, false, 61), "c"), "html", null, true);
            yield "\"><span class=\"tl-entry__day\">";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "date", [], "any", false, false, false, 61), "j"), "html", null, true);
            yield "</span> ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "date", [], "any", false, false, false, 61), "M"), "html", null, true);
            yield "</time>
                ";
            // line 62
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "type", [], "any", false, false, false, 62) == "film_review")) {
                // line 63
                yield "                    ";
                $context["review"] = CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "item", [], "any", false, false, false, 63);
                // line 64
                yield "                    <article class=\"tl-card\" id=\"review-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 64, $this->source); })()), "id", [], "any", false, false, false, 64), "html", null, true);
                yield "\">
                        <a class=\"tl-card__thumb\" href=\"";
                // line 65
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 65, $this->source); })()), "movie", [], "any", false, false, false, 65), "slug", [], "any", false, false, false, 65)]), "html", null, true);
                yield "\" tabindex=\"-1\" aria-hidden=\"true\">";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 65, $this->source); })()), "movie", [], "any", false, false, false, 65)]);
                yield "</a>
                        <div class=\"tl-card__body\">
                            <div class=\"tl-card__meta\"><span class=\"tl-chip\">Film review</span> ";
                // line 67
                yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 67, $this->source); })()), "rating", [], "any", false, false, false, 67), ["size" => "sm", "show_value" => true]);
                yield "</div>
                            <h3 class=\"tl-card__title\"><a href=\"";
                // line 68
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 68, $this->source); })()), "movie", [], "any", false, false, false, 68), "slug", [], "any", false, false, false, 68)]), "html", null, true);
                yield "#review-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 68, $this->source); })()), "id", [], "any", false, false, false, 68), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 68, $this->source); })()), "movie", [], "any", false, false, false, 68), "html", null, true);
                yield "</a></h3>
                            <p class=\"tl-card__headline\">“";
                // line 69
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 69, $this->source); })()), "headline", [], "any", false, false, false, 69), "html", null, true);
                yield "”</p>
                            <p class=\"tl-card__excerpt\">";
                // line 70
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 70, $this->source); })()), "excerpt", [150], "method", false, false, false, 70), "html", null, true);
                yield "</p>
                            ";
                // line 71
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 71, $this->source); })()), "hidden", [], "any", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<span class=\"badge text-bg-warning\">Hidden by a moderator</span>";
                }
                // line 72
                yield "                            ";
                if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 72, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 73
                    yield "                                <div class=\"tl-card__actions\">
                                    <a class=\"btn btn-sm btn-quiet\" href=\"";
                    // line 74
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 74, $this->source); })()), "id", [], "any", false, false, false, 74)]), "html", null, true);
                    yield "\">Edit</a>
                                    ";
                    // line 75
                    yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_delete_review_form.html.twig", ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 75, $this->source); })()), "id", [], "any", false, false, false, 75)]), "token_id" => ("delete-review-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 75, $this->source); })()), "id", [], "any", false, false, false, 75)), "redirect" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 75, $this->source); })()), "request", [], "any", false, false, false, 75), "requestUri", [], "any", false, false, false, 75)]);
                    yield "
                                </div>
                            ";
                }
                // line 78
                yield "                        </div>
                    </article>
                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 80
$context["entry"], "type", [], "any", false, false, false, 80) == "director_review")) {
                // line 81
                yield "                    ";
                $context["review"] = CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "item", [], "any", false, false, false, 81);
                // line 82
                yield "                    <article class=\"tl-card tl-card--director\" id=\"director-review-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 82, $this->source); })()), "id", [], "any", false, false, false, 82), "html", null, true);
                yield "\">
                        <a class=\"tl-card__thumb\" href=\"";
                // line 83
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 83, $this->source); })()), "director", [], "any", false, false, false, 83), "slug", [], "any", false, false, false, 83)]), "html", null, true);
                yield "\" tabindex=\"-1\" aria-hidden=\"true\">
                            ";
                // line 84
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => ["displayName" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 84, $this->source); })()), "director", [], "any", false, false, false, 84), "name", [], "any", false, false, false, 84), "avatarFilename" => null], "size" => 56]);
                yield "
                        </a>
                        <div class=\"tl-card__body\">
                            <div class=\"tl-card__meta\"><span class=\"tl-chip tl-chip--director\"><span aria-hidden=\"true\">🎬</span> Director review</span> ";
                // line 87
                yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 87, $this->source); })()), "rating", [], "any", false, false, false, 87), ["size" => "sm", "show_value" => true]);
                yield "</div>
                            <h3 class=\"tl-card__title\"><a href=\"";
                // line 88
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 88, $this->source); })()), "director", [], "any", false, false, false, 88), "slug", [], "any", false, false, false, 88)]), "html", null, true);
                yield "#director-review-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 88, $this->source); })()), "id", [], "any", false, false, false, 88), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 88, $this->source); })()), "director", [], "any", false, false, false, 88), "name", [], "any", false, false, false, 88), "html", null, true);
                yield "</a></h3>
                            <p class=\"tl-card__headline\">“";
                // line 89
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 89, $this->source); })()), "headline", [], "any", false, false, false, 89), "html", null, true);
                yield "”</p>
                            <p class=\"tl-card__excerpt\">";
                // line 90
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 90, $this->source); })()), "excerpt", [150], "method", false, false, false, 90), "html", null, true);
                yield "</p>
                            ";
                // line 91
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 91, $this->source); })()), "standoutFilm", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<p class=\"tl-card__excerpt mb-0\">Stand-out film: <a href=\"";
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 91, $this->source); })()), "standoutFilm", [], "any", false, false, false, 91), "slug", [], "any", false, false, false, 91)]), "html", null, true);
                    yield "\">";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 91, $this->source); })()), "standoutFilm", [], "any", false, false, false, 91), "html", null, true);
                    yield "</a></p>";
                }
                // line 92
                yield "                            ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 92, $this->source); })()), "hidden", [], "any", false, false, false, 92)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<span class=\"badge text-bg-warning\">Hidden by a moderator</span>";
                }
                // line 93
                yield "                            ";
                if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 93, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 94
                    yield "                                <div class=\"tl-card__actions\">
                                    <a class=\"btn btn-sm btn-quiet\" href=\"";
                    // line 95
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 95, $this->source); })()), "id", [], "any", false, false, false, 95)]), "html", null, true);
                    yield "\">Edit</a>
                                    ";
                    // line 96
                    yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_delete_review_form.html.twig", ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 96, $this->source); })()), "id", [], "any", false, false, false, 96)]), "token_id" => ("delete-director-review-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 96, $this->source); })()), "id", [], "any", false, false, false, 96)), "redirect" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 96, $this->source); })()), "request", [], "any", false, false, false, 96), "requestUri", [], "any", false, false, false, 96)]);
                    yield "
                                </div>
                            ";
                }
                // line 99
                yield "                        </div>
                    </article>
                ";
            } else {
                // line 102
                yield "                    ";
                $context["watched"] = CoreExtension::getAttribute($this->env, $this->source, $context["entry"], "item", [], "any", false, false, false, 102);
                // line 103
                yield "                    <div class=\"tl-card tl-card--watched\">
                        <span class=\"tl-card__thumb tl-card__thumb--small\" aria-hidden=\"true\">";
                // line 104
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["watched"]) || array_key_exists("watched", $context) ? $context["watched"] : (function () { throw new RuntimeError('Variable "watched" does not exist.', 104, $this->source); })()), "movie", [], "any", false, false, false, 104)]);
                yield "</span>
                        <p class=\"mb-0\"><span class=\"tl-chip tl-chip--quiet\">Watched</span> <a href=\"";
                // line 105
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["watched"]) || array_key_exists("watched", $context) ? $context["watched"] : (function () { throw new RuntimeError('Variable "watched" does not exist.', 105, $this->source); })()), "movie", [], "any", false, false, false, 105), "slug", [], "any", false, false, false, 105)]), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["watched"]) || array_key_exists("watched", $context) ? $context["watched"] : (function () { throw new RuntimeError('Variable "watched" does not exist.', 105, $this->source); })()), "movie", [], "any", false, false, false, 105), "html", null, true);
                yield "</a>
                            ";
                // line 106
                if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 106, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<a class=\"small ms-1\" href=\"";
                    yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["watched"]) || array_key_exists("watched", $context) ? $context["watched"] : (function () { throw new RuntimeError('Variable "watched" does not exist.', 106, $this->source); })()), "movie", [], "any", false, false, false, 106), "slug", [], "any", false, false, false, 106)]), "html", null, true);
                    yield "\">Review it<span class=\"visually-hidden\">: ";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["watched"]) || array_key_exists("watched", $context) ? $context["watched"] : (function () { throw new RuntimeError('Variable "watched" does not exist.', 106, $this->source); })()), "movie", [], "any", false, false, false, 106), "title", [], "any", false, false, false, 106), "html", null, true);
                    yield "</span></a>";
                }
                yield "</p>
                    </div>
                ";
            }
            // line 109
            yield "            </li>
            ";
            // line 110
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 110)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "</ol>";
            }
            // line 111
            yield "        ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        if (!$context['_iterated']) {
            // line 112
            yield "            <div class=\"empty-state text-center py-5\">
                ";
            // line 113
            if ((($tmp = (isset($context["own_profile"]) || array_key_exists("own_profile", $context) ? $context["own_profile"] : (function () { throw new RuntimeError('Variable "own_profile" does not exist.', 113, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 114
                yield "                    <p class=\"fs-5 mb-2\">Your timeline is empty.</p>
                    <a href=\"";
                // line 115
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_write");
                yield "\" class=\"btn btn-warning\">Write a review</a>
                ";
            } else {
                // line 117
                yield "                    <p class=\"fs-5 mb-0\">Nothing to show here yet.</p>
                ";
            }
            // line 119
            yield "            </div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['entry'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 121
        yield "    </section>
    ";
        // line 122
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["entries"]) || array_key_exists("entries", $context) ? $context["entries"] : (function () { throw new RuntimeError('Variable "entries" does not exist.', 122, $this->source); })()), "pageCount", [], "any", false, false, false, 122) > 1)) {
            // line 123
            yield "        <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Timeline pages\">";
            yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["entries"]) || array_key_exists("entries", $context) ? $context["entries"] : (function () { throw new RuntimeError('Variable "entries" does not exist.', 123, $this->source); })()));
            yield "</nav>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "profile/show.html.twig";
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
        return array (  512 => 123,  510 => 122,  507 => 121,  499 => 119,  495 => 117,  490 => 115,  487 => 114,  485 => 113,  482 => 112,  469 => 111,  465 => 110,  462 => 109,  450 => 106,  444 => 105,  440 => 104,  437 => 103,  434 => 102,  429 => 99,  423 => 96,  419 => 95,  416 => 94,  413 => 93,  408 => 92,  400 => 91,  396 => 90,  392 => 89,  384 => 88,  380 => 87,  374 => 84,  370 => 83,  365 => 82,  362 => 81,  360 => 80,  356 => 78,  350 => 75,  346 => 74,  343 => 73,  340 => 72,  336 => 71,  332 => 70,  328 => 69,  320 => 68,  316 => 67,  309 => 65,  304 => 64,  301 => 63,  299 => 62,  291 => 61,  287 => 60,  284 => 59,  281 => 58,  279 => 57,  273 => 55,  268 => 54,  265 => 53,  262 => 52,  243 => 51,  241 => 50,  236 => 47,  230 => 45,  228 => 44,  222 => 41,  216 => 38,  209 => 34,  204 => 33,  202 => 32,  199 => 31,  188 => 29,  181 => 28,  177 => 27,  173 => 25,  169 => 22,  163 => 21,  160 => 20,  154 => 19,  151 => 18,  145 => 17,  139 => 16,  133 => 15,  129 => 14,  125 => 12,  121 => 11,  117 => 10,  113 => 9,  108 => 7,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ own_profile ? \x27My activity\x27 : member.displayName }}{% endblock %}

{% block body %}
    <section class=\"profile-header d-flex flex-wrap align-items-center gap-3 mb-3\">
        {{ include(\x27_partials/_avatar.html.twig\x27, {user: member, size: 72}) }}
        <div class=\"flex-grow-1\">
            <h1 class=\"h3 mb-1\">{{ member.displayName }}
                {% if \x27ROLE_ADMIN\x27 in member.roles %}<span class=\"badge text-bg-danger align-middle fs-6\">Admin</span>
                {% elseif \x27ROLE_MODERATOR\x27 in member.roles %}<span class=\"badge text-bg-warning align-middle fs-6\">Moderator</span>{% endif %}
            </h1>
            <ul class=\"profile-stats list-unstyled small mb-0\">
                <li>Member since {{ member.createdAt|date(\x27F Y\x27) }}</li>
                <li><strong>{{ review_count }}</strong> film {{ review_count == 1 ? \x27review\x27 : \x27reviews\x27 }}</li>
                <li><strong>{{ director_review_count }}</strong> director {{ director_review_count == 1 ? \x27review\x27 : \x27reviews\x27 }}</li>
                {% if show_all_watched %}<li><strong>{{ watched_count }}</strong> watched</li>{% endif %}
            </ul>
            {% if member.bio %}<p class=\"mb-0 mt-1\">{{ member.bio }}</p>{% endif %}
        </div>
        {% if own_profile %}<a href=\"{{ path(\x27app_profile_edit\x27) }}\" class=\"btn btn-outline-secondary btn-sm\">Edit profile</a>{% endif %}
    </section>

    {# Toolbar: timeline filter + (own profile) watched-list visibility switch #}
    <div id=\"watched\" class=\"timeline-bar\">
        <ul class=\"nav nav-pills small\" aria-label=\"Show on the timeline\">
            {% for label, f in constant(\x27App\\\\Service\\\\ProfileTimeline::FILTERS\x27) %}
                <li class=\"nav-item\"><a class=\"nav-link {{ f == filter ? \x27active\x27 }}\" {{ f == filter ? \x27aria-current=\"page\"\x27 }}
                    href=\"{{ app.request.attributes.get(\x27_route\x27) == \x27app_profile\x27 ? path(\x27app_profile\x27, {show: f}) : path(\x27app_member_show\x27, {id: member.id, show: f}) }}\">{{ label }}</a></li>
            {% endfor %}
        </ul>
        {% if own_profile %}
            <form method=\"post\" action=\"{{ path(\x27app_profile_watched_visibility\x27) }}\" class=\"watched-visibility\" data-controller=\"autosubmit\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27watched-visibility\x27) }}\">
                <input type=\"hidden\" name=\"public\" value=\"0\">
                <div class=\"form-check form-switch mb-0\">
                    <input class=\"form-check-input\" type=\"checkbox\" role=\"switch\" id=\"watched-public\" name=\"public\" value=\"1\"
                           {{ member.watchedPublic ? \x27checked\x27 }} data-action=\"change->autosubmit#submit\" aria-describedby=\"watched-public-help\">
                    <label class=\"form-check-label small\" for=\"watched-public\">Show films I watched publicly</label>
                </div>
                <div id=\"watched-public-help\" class=\"visually-hidden\">Currently {{ member.watchedPublic ? \x27public\x27 : \x27private\x27 }}. Your reviews are public either way.</div>
                <noscript><button type=\"submit\" class=\"btn btn-sm btn-quiet\">Save</button></noscript>
            </form>
        {% elseif not show_all_watched %}
            <span class=\"small text-body-secondary\">{{ member.displayName }} keeps their watched list private.</span>
        {% endif %}
    </div>

    <section class=\"timeline\" aria-label=\"Activity timeline\">
        {% set month = null %}
        {% for entry in entries %}
            {% set entry_month = entry.date|date(\x27F Y\x27) %}
            {% if entry_month != month %}
                {% if month is not null %}</ol>{% endif %}
                <h2 class=\"timeline__month\">{{ entry_month }}</h2>
                <ol class=\"timeline__list list-unstyled\">
                {% set month = entry_month %}
            {% endif %}

            <li class=\"tl-entry tl-entry--{{ entry.type|replace({\x27_\x27: \x27-\x27}) }}\">
                <time class=\"tl-entry__date\" datetime=\"{{ entry.date|date(\x27c\x27) }}\"><span class=\"tl-entry__day\">{{ entry.date|date(\x27j\x27) }}</span> {{ entry.date|date(\x27M\x27) }}</time>
                {% if entry.type == \x27film_review\x27 %}
                    {% set review = entry.item %}
                    <article class=\"tl-card\" id=\"review-{{ review.id }}\">
                        <a class=\"tl-card__thumb\" href=\"{{ path(\x27app_movie_show\x27, {slug: review.movie.slug}) }}\" tabindex=\"-1\" aria-hidden=\"true\">{{ include(\x27_partials/_poster.html.twig\x27, {movie: review.movie}) }}</a>
                        <div class=\"tl-card__body\">
                            <div class=\"tl-card__meta\"><span class=\"tl-chip\">Film review</span> {{ awd_rating_stars(review.rating, {size: \x27sm\x27, show_value: true}) }}</div>
                            <h3 class=\"tl-card__title\"><a href=\"{{ path(\x27app_movie_show\x27, {slug: review.movie.slug}) }}#review-{{ review.id }}\">{{ review.movie }}</a></h3>
                            <p class=\"tl-card__headline\">“{{ review.headline }}”</p>
                            <p class=\"tl-card__excerpt\">{{ review.excerpt(150) }}</p>
                            {% if review.hidden %}<span class=\"badge text-bg-warning\">Hidden by a moderator</span>{% endif %}
                            {% if own_profile %}
                                <div class=\"tl-card__actions\">
                                    <a class=\"btn btn-sm btn-quiet\" href=\"{{ path(\x27app_review_edit\x27, {id: review.id}) }}\">Edit</a>
                                    {{ include(\x27_partials/_delete_review_form.html.twig\x27, {action: path(\x27app_review_delete\x27, {id: review.id}), token_id: \x27delete-review-\x27 ~ review.id, redirect: app.request.requestUri}) }}
                                </div>
                            {% endif %}
                        </div>
                    </article>
                {% elseif entry.type == \x27director_review\x27 %}
                    {% set review = entry.item %}
                    <article class=\"tl-card tl-card--director\" id=\"director-review-{{ review.id }}\">
                        <a class=\"tl-card__thumb\" href=\"{{ path(\x27app_director_show\x27, {slug: review.director.slug}) }}\" tabindex=\"-1\" aria-hidden=\"true\">
                            {{ include(\x27_partials/_avatar.html.twig\x27, {user: {displayName: review.director.name, avatarFilename: null}, size: 56}) }}
                        </a>
                        <div class=\"tl-card__body\">
                            <div class=\"tl-card__meta\"><span class=\"tl-chip tl-chip--director\"><span aria-hidden=\"true\">🎬</span> Director review</span> {{ awd_rating_stars(review.rating, {size: \x27sm\x27, show_value: true}) }}</div>
                            <h3 class=\"tl-card__title\"><a href=\"{{ path(\x27app_director_show\x27, {slug: review.director.slug}) }}#director-review-{{ review.id }}\">{{ review.director.name }}</a></h3>
                            <p class=\"tl-card__headline\">“{{ review.headline }}”</p>
                            <p class=\"tl-card__excerpt\">{{ review.excerpt(150) }}</p>
                            {% if review.standoutFilm %}<p class=\"tl-card__excerpt mb-0\">Stand-out film: <a href=\"{{ path(\x27app_movie_show\x27, {slug: review.standoutFilm.slug}) }}\">{{ review.standoutFilm }}</a></p>{% endif %}
                            {% if review.hidden %}<span class=\"badge text-bg-warning\">Hidden by a moderator</span>{% endif %}
                            {% if own_profile %}
                                <div class=\"tl-card__actions\">
                                    <a class=\"btn btn-sm btn-quiet\" href=\"{{ path(\x27app_director_review_edit\x27, {id: review.id}) }}\">Edit</a>
                                    {{ include(\x27_partials/_delete_review_form.html.twig\x27, {action: path(\x27app_director_review_delete\x27, {id: review.id}), token_id: \x27delete-director-review-\x27 ~ review.id, redirect: app.request.requestUri}) }}
                                </div>
                            {% endif %}
                        </div>
                    </article>
                {% else %}
                    {% set watched = entry.item %}
                    <div class=\"tl-card tl-card--watched\">
                        <span class=\"tl-card__thumb tl-card__thumb--small\" aria-hidden=\"true\">{{ include(\x27_partials/_poster.html.twig\x27, {movie: watched.movie}) }}</span>
                        <p class=\"mb-0\"><span class=\"tl-chip tl-chip--quiet\">Watched</span> <a href=\"{{ path(\x27app_movie_show\x27, {slug: watched.movie.slug}) }}\">{{ watched.movie }}</a>
                            {% if own_profile %}<a class=\"small ms-1\" href=\"{{ path(\x27app_review_new\x27, {slug: watched.movie.slug}) }}\">Review it<span class=\"visually-hidden\">: {{ watched.movie.title }}</span></a>{% endif %}</p>
                    </div>
                {% endif %}
            </li>
            {% if loop.last %}</ol>{% endif %}
        {% else %}
            <div class=\"empty-state text-center py-5\">
                {% if own_profile %}
                    <p class=\"fs-5 mb-2\">Your timeline is empty.</p>
                    <a href=\"{{ path(\x27app_review_write\x27) }}\" class=\"btn btn-warning\">Write a review</a>
                {% else %}
                    <p class=\"fs-5 mb-0\">Nothing to show here yet.</p>
                {% endif %}
            </div>
        {% endfor %}
    </section>
    {% if entries.pageCount > 1 %}
        <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Timeline pages\">{{ knp_pagination_render(entries) }}</nav>
    {% endif %}
{% endblock %}
", "profile/show.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\profile\\show.html.twig");
    }
}
