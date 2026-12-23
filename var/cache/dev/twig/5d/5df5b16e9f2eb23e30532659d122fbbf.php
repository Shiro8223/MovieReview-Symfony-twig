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

/* movie/show.html.twig */
class __TwigTemplate_b5e756cb0fbad926f543768cfb5c8dc6 extends Template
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
            'meta_description' => [$this, 'block_meta_description'],
            'hero' => [$this, 'block_hero'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/show.html.twig"));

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

        yield (string) $this->escaper->escape((isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })()), "html", null, true);
        yield ": reviews";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 4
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

        yield "Reviews of ";
        yield (string) $this->escaper->escape((isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })()), "html", null, true);
        yield " directed by ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })()), "director", [], "any", false, false, false, 4), "name", [], "any", false, false, false, 4), "html", null, true);
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })()), "reviewCount", [], "any", false, false, false, 4)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield ", rated ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })()), "averageRating", [], "any", false, false, false, 4), 1), "html", null, true);
            yield "/5 from ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })()), "reviewCount", [], "any", false, false, false, 4), "html", null, true);
            yield " reviews";
        }
        yield ".";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 6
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

        // line 7
        yield "    <section class=\"movie-hero\" style=\"--hue: ";
        yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->hue(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 7, $this->source); })()), "title", [], "any", false, false, false, 7)), "html", null, true);
        yield "\">
        <div class=\"container py-4 py-lg-5\">
            <div class=\"row g-4 align-items-start\">
                <div class=\"col-5 col-md-3\">";
        // line 10
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 10, $this->source); })()), "eager" => true]);
        yield "</div>
                <div class=\"col-md-9\">
                    <nav aria-label=\"breadcrumb\">
                        <ol class=\"breadcrumb small mb-2\">
                            <li class=\"breadcrumb-item\"><a href=\"";
        // line 14
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index");
        yield "\">Movies</a></li>
                            <li class=\"breadcrumb-item active\" aria-current=\"page\">";
        // line 15
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 15, $this->source); })()), "title", [], "any", false, false, false, 15), "html", null, true);
        yield "</li>
                        </ol>
                    </nav>
                    <h1 class=\"display-6 fw-bold mb-1\">";
        // line 18
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 18, $this->source); })()), "title", [], "any", false, false, false, 18), "html", null, true);
        yield " <span class=\"fw-light opacity-75\">(";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 18, $this->source); })()), "releaseYear", [], "any", false, false, false, 18), "html", null, true);
        yield ")</span></h1>
                    <p class=\"mb-3 opacity-75\">
                        ";
        // line 20
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 20, $this->source); })()), "runningTimeLabel", [], "any", false, false, false, 20), "html", null, true);
        yield "
                        ";
        // line 21
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 21, $this->source); })()), "genres", [], "any", false, false, false, 21));
        foreach ($context['_seq'] as $context["_key"] => $context["genre"]) {
            yield " &middot; <a class=\"link-light\" href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["genres[]" => CoreExtension::getAttribute($this->env, $this->source, $context["genre"], "slug", [], "any", false, false, false, 21)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["genre"], "name", [], "any", false, false, false, 21), "html", null, true);
            yield "</a>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['genre'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 22
        yield "                    </p>

                    <dl class=\"row mb-3 movie-facts\">
                        <dt class=\"col-sm-2\">Director</dt>
                        <dd class=\"col-sm-10\">
                            <a class=\"link-light fw-semibold\" href=\"";
        // line 27
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 27, $this->source); })()), "director", [], "any", false, false, false, 27), "slug", [], "any", false, false, false, 27)]), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 27, $this->source); })()), "director", [], "any", false, false, false, 27), "name", [], "any", false, false, false, 27), "html", null, true);
        yield "</a>
                            ";
        // line 28
        if (((($tmp = (isset($context["director_summary"]) || array_key_exists("director_summary", $context) ? $context["director_summary"] : (function () { throw new RuntimeError('Variable "director_summary" does not exist.', 28, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["director_summary"]) || array_key_exists("director_summary", $context) ? $context["director_summary"] : (function () { throw new RuntimeError('Variable "director_summary" does not exist.', 28, $this->source); })()), "isEmpty", [], "any", false, false, false, 28)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
            // line 29
            yield "                                <span class=\"ms-2 small opacity-75\">";
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["director_summary"]) || array_key_exists("director_summary", $context) ? $context["director_summary"] : (function () { throw new RuntimeError('Variable "director_summary" does not exist.', 29, $this->source); })()), "average", [], "any", false, false, false, 29), ["size" => "sm"]);
            yield " ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director_summary"]) || array_key_exists("director_summary", $context) ? $context["director_summary"] : (function () { throw new RuntimeError('Variable "director_summary" does not exist.', 29, $this->source); })()), "average", [], "any", false, false, false, 29), 1), "html", null, true);
            yield " as a director (";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director_summary"]) || array_key_exists("director_summary", $context) ? $context["director_summary"] : (function () { throw new RuntimeError('Variable "director_summary" does not exist.', 29, $this->source); })()), "count", [], "any", false, false, false, 29), "html", null, true);
            yield ")</span>
                            ";
        }
        // line 31
        yield "                        </dd>
                        <dt class=\"col-sm-2\">Starring</dt>
                        <dd class=\"col-sm-10\">
                            ";
        // line 34
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 34, $this->source); })()), "cast", [], "any", false, false, false, 34));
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
        foreach ($context['_seq'] as $context["_key"] => $context["actor"]) {
            yield "<a class=\"link-light\" href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["q" => CoreExtension::getAttribute($this->env, $this->source, $context["actor"], "name", [], "any", false, false, false, 34)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["actor"], "name", [], "any", false, false, false, 34), "html", null, true);
            yield "</a>";
            yield (string) (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (", ") : (""));
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['actor'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 35
        yield "                        </dd>
                    </dl>

                    ";
        // line 38
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 38, $this->source); })()), "synopsis", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<p class=\"lead fs-6 mb-3\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 38, $this->source); })()), "synopsis", [], "any", false, false, false, 38), "html", null, true);
            yield "</p>";
        }
        // line 39
        yield "
                    <div class=\"d-flex flex-wrap gap-2\">
                        ";
        // line 41
        if ((($tmp = (isset($context["my_review"]) || array_key_exists("my_review", $context) ? $context["my_review"] : (function () { throw new RuntimeError('Variable "my_review" does not exist.', 41, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "                            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["my_review"]) || array_key_exists("my_review", $context) ? $context["my_review"] : (function () { throw new RuntimeError('Variable "my_review" does not exist.', 42, $this->source); })()), "id", [], "any", false, false, false, 42)]), "html", null, true);
            yield "\" class=\"btn btn-warning\">Edit your review</a>
                        ";
        } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 44
            yield "                            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 44, $this->source); })()), "slug", [], "any", false, false, false, 44)]), "html", null, true);
            yield "\" class=\"btn btn-warning\">Write a review</a>
                        ";
        } else {
            // line 46
            yield "                            <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-warning\">Log in to review</a>
                        ";
        }
        // line 48
        yield "                        ";
        if ((($tmp = (isset($context["my_review"]) || array_key_exists("my_review", $context) ? $context["my_review"] : (function () { throw new RuntimeError('Variable "my_review" does not exist.', 48, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "                            <span class=\"btn btn-outline-light watched-btn disabled\" aria-disabled=\"true\"><span aria-hidden=\"true\">✓</span> Watched (you reviewed it)</span>
                        ";
        } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 51
            yield "                            ";
            // line 52
            yield "                            <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_watched", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 52, $this->source); })()), "slug", [], "any", false, false, false, 52)]), "html", null, true);
            yield "\" data-controller=\"watched\" data-action=\"submit->watched#toggle\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 53
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("watched-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 53, $this->source); })()), "id", [], "any", false, false, false, 53))), "html", null, true);
            yield "\">
                                <button type=\"submit\" class=\"btn btn-outline-light watched-btn\" aria-pressed=\"";
            // line 54
            yield (string) (((($tmp = (isset($context["has_watched"]) || array_key_exists("has_watched", $context) ? $context["has_watched"] : (function () { throw new RuntimeError('Variable "has_watched" does not exist.', 54, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
            yield "\" data-watched-target=\"button\">
                                    <span aria-hidden=\"true\" data-watched-target=\"icon\">";
            // line 55
            yield (string) (((($tmp = (isset($context["has_watched"]) || array_key_exists("has_watched", $context) ? $context["has_watched"] : (function () { throw new RuntimeError('Variable "has_watched" does not exist.', 55, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✓") : ("+"));
            yield "</span>
                                    <span data-watched-target=\"label\">";
            // line 56
            yield (string) (((($tmp = (isset($context["has_watched"]) || array_key_exists("has_watched", $context) ? $context["has_watched"] : (function () { throw new RuntimeError('Variable "has_watched" does not exist.', 56, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Watched") : ("Mark as watched"));
            yield "</span>
                                </button>
                            </form>
                        ";
        }
        // line 60
        yield "                        ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("MOVIE_EDIT", (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 60, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 61
            yield "                            <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_edit", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 61, $this->source); })()), "slug", [], "any", false, false, false, 61)]), "html", null, true);
            yield "\" class=\"btn btn-outline-light\">Edit details</a>
                        ";
        }
        // line 63
        yield "                        ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("MOVIE_DELETE", (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 63, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 64
            yield "                            <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_delete", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 64, $this->source); })()), "slug", [], "any", false, false, false, 64)]), "html", null, true);
            yield "\"
                                  data-controller=\"confirm\" data-confirm-title-value=\"Delete ";
            // line 65
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 65, $this->source); })()), "title", [], "any", false, false, false, 65), "html", null, true);
            yield "?\" data-confirm-button-value=\"Delete film\" data-confirm-message-value=\"Delete ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 65, $this->source); })()), "title", [], "any", false, false, false, 65), "html", null, true);
            yield " and all ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 65, $this->source); })()), "reviewCount", [], "any", false, false, false, 65), "html", null, true);
            yield " of its reviews? This cannot be undone.\" data-action=\"confirm#ask\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 66
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-movie-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 66, $this->source); })()), "id", [], "any", false, false, false, 66))), "html", null, true);
            yield "\">
                                <button type=\"submit\" class=\"btn btn-outline-danger\">Delete movie</button>
                            </form>
                        ";
        }
        // line 70
        yield "                    </div>
                    ";
        // line 71
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 71, $this->source); })()), "addedBy", [], "any", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<p class=\"small opacity-75 mt-3 mb-0\">Added by ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 71, $this->source); })()), "addedBy", [], "any", false, false, false, 71), "displayName", [], "any", false, false, false, 71), "html", null, true);
            yield " on ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 71, $this->source); })()), "createdAt", [], "any", false, false, false, 71), "j M Y"), "html", null, true);
            yield "</p>";
        }
        // line 72
        yield "                </div>
            </div>
        </div>
    </section>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 78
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

        // line 79
        yield "    <div class=\"row g-4\">
        <aside class=\"col-lg-4 order-lg-2\" aria-labelledby=\"rating-heading\">
            <div class=\"rating-panel\">
                <h2 id=\"rating-heading\" class=\"h5\">Audience rating</h2>
                ";
        // line 83
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 83, $this->source); })()), "isEmpty", [], "any", false, false, false, 83)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 84
            yield "                    <p class=\"text-body-secondary mb-0\">No reviews yet. Yours could be the first.</p>
                ";
        } else {
            // line 86
            yield "                    <div class=\"d-flex align-items-center gap-3 mb-2\">
                        <span class=\"rating-big\">";
            // line 87
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 87, $this->source); })()), "average", [], "any", false, false, false, 87), 1), "html", null, true);
            yield "</span>
                        <div>
                            ";
            // line 89
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 89, $this->source); })()), "average", [], "any", false, false, false, 89), ["size" => "lg"]);
            yield "
                            <div class=\"small text-body-secondary\">";
            // line 90
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 90, $this->source); })()), "count", [], "any", false, false, false, 90), "html", null, true);
            yield " ";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 90, $this->source); })()), "count", [], "any", false, false, false, 90) == 1)) ? ("review") : ("reviews"));
            yield "</div>
                        </div>
                    </div>
                    ";
            // line 93
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderSummary($this->env, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 93, $this->source); })()));
            yield "
                    <p class=\"small text-body-secondary mt-3 mb-0\">
                        Ranking score <strong>";
            // line 95
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["weighted_rating"]) || array_key_exists("weighted_rating", $context) ? $context["weighted_rating"] : (function () { throw new RuntimeError('Variable "weighted_rating" does not exist.', 95, $this->source); })()), 2), "html", null, true);
            yield "</strong>
                        <span data-bs-toggle=\"tooltip\" title=\"A Bayesian average: films with few reviews are pulled towards the site-wide mean until they collect more.\">ⓘ</span>
                    </p>
                ";
        }
        // line 99
        yield "            </div>
        </aside>

        <section class=\"col-lg-8 order-lg-1\" aria-labelledby=\"reviews-heading\">
            <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
                <h2 id=\"reviews-heading\" class=\"h4 mb-0\">Reviews</h2>
                <form method=\"get\" class=\"d-flex align-items-center gap-2\" data-controller=\"autosubmit\">
                    <label for=\"review-sort\" class=\"small text-nowrap\">Sort by</label>
                    <select id=\"review-sort\" name=\"sort\" class=\"form-select form-select-sm\" data-action=\"autosubmit#submit\">
                        ";
        // line 108
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::constant("App\\Repository\\ReviewRepository::SORTS"));
        foreach ($context['_seq'] as $context["label"] => $context["value"]) {
            // line 109
            yield "                            <option value=\"";
            yield (string) $this->escaper->escape($context["value"], "html", null, true);
            yield "\" ";
            yield (string) ((($context["value"] == (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 109, $this->source); })()))) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['value'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 111
        yield "                    </select>
                    <noscript><button class=\"btn btn-sm btn-secondary\">Go</button></noscript>
                </form>
            </div>

            ";
        // line 116
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 116, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["review"]) {
            // line 117
            yield "                ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_review_card.html.twig", ["review" => $context["review"]]);
            yield "
            ";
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
        // line 118
        if (!$context['_iterated']) {
            // line 119
            yield "                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5\">Nobody has reviewed ";
            // line 120
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 120, $this->source); })()), "title", [], "any", false, false, false, 120), "html", null, true);
            yield " yet.</p>
                    ";
            // line 121
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<a class=\"btn btn-warning\" href=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 121, $this->source); })()), "slug", [], "any", false, false, false, 121)]), "html", null, true);
                yield "\">Write the first review</a>";
            }
            // line 122
            yield "                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['review'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 124
        yield "
            <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Review pages\">";
        // line 125
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 125, $this->source); })()));
        yield "</nav>
        </section>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "movie/show.html.twig";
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
        return array (  535 => 125,  532 => 124,  524 => 122,  518 => 121,  514 => 120,  511 => 119,  509 => 118,  494 => 117,  476 => 116,  469 => 111,  455 => 109,  451 => 108,  440 => 99,  433 => 95,  428 => 93,  420 => 90,  416 => 89,  411 => 87,  408 => 86,  404 => 84,  402 => 83,  396 => 79,  383 => 78,  368 => 72,  360 => 71,  357 => 70,  350 => 66,  342 => 65,  337 => 64,  334 => 63,  328 => 61,  325 => 60,  318 => 56,  314 => 55,  310 => 54,  306 => 53,  301 => 52,  299 => 51,  295 => 49,  292 => 48,  286 => 46,  280 => 44,  274 => 42,  272 => 41,  268 => 39,  262 => 38,  257 => 35,  221 => 34,  216 => 31,  206 => 29,  204 => 28,  198 => 27,  191 => 22,  177 => 21,  173 => 20,  166 => 18,  160 => 15,  156 => 14,  149 => 10,  142 => 7,  129 => 6,  95 => 4,  71 => 3,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ movie }}: reviews{% endblock %}
{% block meta_description %}Reviews of {{ movie }} directed by {{ movie.director.name }}{% if movie.reviewCount %}, rated {{ movie.averageRating|number_format(1) }}/5 from {{ movie.reviewCount }} reviews{% endif %}.{% endblock %}

{% block hero %}
    <section class=\"movie-hero\" style=\"--hue: {{ movie.title|hue }}\">
        <div class=\"container py-4 py-lg-5\">
            <div class=\"row g-4 align-items-start\">
                <div class=\"col-5 col-md-3\">{{ include(\x27_partials/_poster.html.twig\x27, {movie: movie, eager: true}) }}</div>
                <div class=\"col-md-9\">
                    <nav aria-label=\"breadcrumb\">
                        <ol class=\"breadcrumb small mb-2\">
                            <li class=\"breadcrumb-item\"><a href=\"{{ path(\x27app_movie_index\x27) }}\">Movies</a></li>
                            <li class=\"breadcrumb-item active\" aria-current=\"page\">{{ movie.title }}</li>
                        </ol>
                    </nav>
                    <h1 class=\"display-6 fw-bold mb-1\">{{ movie.title }} <span class=\"fw-light opacity-75\">({{ movie.releaseYear }})</span></h1>
                    <p class=\"mb-3 opacity-75\">
                        {{ movie.runningTimeLabel }}
                        {% for genre in movie.genres %} &middot; <a class=\"link-light\" href=\"{{ path(\x27app_movie_index\x27, {\x27genres[]\x27: genre.slug}) }}\">{{ genre.name }}</a>{% endfor %}
                    </p>

                    <dl class=\"row mb-3 movie-facts\">
                        <dt class=\"col-sm-2\">Director</dt>
                        <dd class=\"col-sm-10\">
                            <a class=\"link-light fw-semibold\" href=\"{{ path(\x27app_director_show\x27, {slug: movie.director.slug}) }}\">{{ movie.director.name }}</a>
                            {% if director_summary and not director_summary.isEmpty %}
                                <span class=\"ms-2 small opacity-75\">{{ awd_rating_stars(director_summary.average, {size: \x27sm\x27}) }} {{ director_summary.average|number_format(1) }} as a director ({{ director_summary.count }})</span>
                            {% endif %}
                        </dd>
                        <dt class=\"col-sm-2\">Starring</dt>
                        <dd class=\"col-sm-10\">
                            {% for actor in movie.cast %}<a class=\"link-light\" href=\"{{ path(\x27app_movie_index\x27, {q: actor.name}) }}\">{{ actor.name }}</a>{{ not loop.last ? \x27, \x27 }}{% endfor %}
                        </dd>
                    </dl>

                    {% if movie.synopsis %}<p class=\"lead fs-6 mb-3\">{{ movie.synopsis }}</p>{% endif %}

                    <div class=\"d-flex flex-wrap gap-2\">
                        {% if my_review %}
                            <a href=\"{{ path(\x27app_review_edit\x27, {id: my_review.id}) }}\" class=\"btn btn-warning\">Edit your review</a>
                        {% elseif is_granted(\x27ROLE_USER\x27) %}
                            <a href=\"{{ path(\x27app_review_new\x27, {slug: movie.slug}) }}\" class=\"btn btn-warning\">Write a review</a>
                        {% else %}
                            <a href=\"{{ path(\x27app_login\x27) }}\" class=\"btn btn-warning\">Log in to review</a>
                        {% endif %}
                        {% if my_review %}
                            <span class=\"btn btn-outline-light watched-btn disabled\" aria-disabled=\"true\"><span aria-hidden=\"true\">✓</span> Watched (you reviewed it)</span>
                        {% elseif is_granted(\x27ROLE_USER\x27) %}
                            {# Watched toggle: plain POST without JavaScript, fetch() + JSON with watched_controller.js. #}
                            <form method=\"post\" action=\"{{ path(\x27app_movie_watched\x27, {slug: movie.slug}) }}\" data-controller=\"watched\" data-action=\"submit->watched#toggle\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27watched-\x27 ~ movie.id) }}\">
                                <button type=\"submit\" class=\"btn btn-outline-light watched-btn\" aria-pressed=\"{{ has_watched ? \x27true\x27 : \x27false\x27 }}\" data-watched-target=\"button\">
                                    <span aria-hidden=\"true\" data-watched-target=\"icon\">{{ has_watched ? \x27✓\x27 : \x27+\x27 }}</span>
                                    <span data-watched-target=\"label\">{{ has_watched ? \x27Watched\x27 : \x27Mark as watched\x27 }}</span>
                                </button>
                            </form>
                        {% endif %}
                        {% if is_granted(\x27MOVIE_EDIT\x27, movie) %}
                            <a href=\"{{ path(\x27app_movie_edit\x27, {slug: movie.slug}) }}\" class=\"btn btn-outline-light\">Edit details</a>
                        {% endif %}
                        {% if is_granted(\x27MOVIE_DELETE\x27, movie) %}
                            <form method=\"post\" action=\"{{ path(\x27app_movie_delete\x27, {slug: movie.slug}) }}\"
                                  data-controller=\"confirm\" data-confirm-title-value=\"Delete {{ movie.title }}?\" data-confirm-button-value=\"Delete film\" data-confirm-message-value=\"Delete {{ movie.title }} and all {{ movie.reviewCount }} of its reviews? This cannot be undone.\" data-action=\"confirm#ask\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-movie-\x27 ~ movie.id) }}\">
                                <button type=\"submit\" class=\"btn btn-outline-danger\">Delete movie</button>
                            </form>
                        {% endif %}
                    </div>
                    {% if movie.addedBy %}<p class=\"small opacity-75 mt-3 mb-0\">Added by {{ movie.addedBy.displayName }} on {{ movie.createdAt|date(\x27j M Y\x27) }}</p>{% endif %}
                </div>
            </div>
        </div>
    </section>
{% endblock %}

{% block body %}
    <div class=\"row g-4\">
        <aside class=\"col-lg-4 order-lg-2\" aria-labelledby=\"rating-heading\">
            <div class=\"rating-panel\">
                <h2 id=\"rating-heading\" class=\"h5\">Audience rating</h2>
                {% if summary.isEmpty %}
                    <p class=\"text-body-secondary mb-0\">No reviews yet. Yours could be the first.</p>
                {% else %}
                    <div class=\"d-flex align-items-center gap-3 mb-2\">
                        <span class=\"rating-big\">{{ summary.average|number_format(1) }}</span>
                        <div>
                            {{ awd_rating_stars(summary.average, {size: \x27lg\x27}) }}
                            <div class=\"small text-body-secondary\">{{ summary.count }} {{ summary.count == 1 ? \x27review\x27 : \x27reviews\x27 }}</div>
                        </div>
                    </div>
                    {{ awd_rating_summary(summary) }}
                    <p class=\"small text-body-secondary mt-3 mb-0\">
                        Ranking score <strong>{{ weighted_rating|number_format(2) }}</strong>
                        <span data-bs-toggle=\"tooltip\" title=\"A Bayesian average: films with few reviews are pulled towards the site-wide mean until they collect more.\">ⓘ</span>
                    </p>
                {% endif %}
            </div>
        </aside>

        <section class=\"col-lg-8 order-lg-1\" aria-labelledby=\"reviews-heading\">
            <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
                <h2 id=\"reviews-heading\" class=\"h4 mb-0\">Reviews</h2>
                <form method=\"get\" class=\"d-flex align-items-center gap-2\" data-controller=\"autosubmit\">
                    <label for=\"review-sort\" class=\"small text-nowrap\">Sort by</label>
                    <select id=\"review-sort\" name=\"sort\" class=\"form-select form-select-sm\" data-action=\"autosubmit#submit\">
                        {% for label, value in constant(\x27App\\\\Repository\\\\ReviewRepository::SORTS\x27) %}
                            <option value=\"{{ value }}\" {{ value == sort ? \x27selected\x27 }}>{{ label }}</option>
                        {% endfor %}
                    </select>
                    <noscript><button class=\"btn btn-sm btn-secondary\">Go</button></noscript>
                </form>
            </div>

            {% for review in reviews %}
                {{ include(\x27_partials/_review_card.html.twig\x27, {review: review}) }}
            {% else %}
                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5\">Nobody has reviewed {{ movie.title }} yet.</p>
                    {% if is_granted(\x27ROLE_USER\x27) %}<a class=\"btn btn-warning\" href=\"{{ path(\x27app_review_new\x27, {slug: movie.slug}) }}\">Write the first review</a>{% endif %}
                </div>
            {% endfor %}

            <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Review pages\">{{ knp_pagination_render(reviews) }}</nav>
        </section>
    </div>
{% endblock %}
", "movie/show.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\movie\\show.html.twig");
    }
}
