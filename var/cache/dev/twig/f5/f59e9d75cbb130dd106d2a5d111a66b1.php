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

/* director/show.html.twig */
class __TwigTemplate_bb639cc36b5dce231b58f1bb52618570 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/show.html.twig"));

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

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 3, $this->source); })()), "name", [], "any", false, false, false, 3), "html", null, true);
        yield ": director";
        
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

        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 4, $this->source); })()), "name", [], "any", false, false, false, 4), "html", null, true);
        yield ": films on ";
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 4, $this->source); })()), "html", null, true);
        yield " and member reviews of their work as a director.";
        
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
        yield "    ";
        $context["span"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 7, $this->source); })()), "directingSpan", [], "any", false, false, false, 7);
        // line 8
        yield "    <section class=\"director-hero\">
        <div class=\"container py-4 py-lg-5\">
            <nav aria-label=\"breadcrumb\">
                <ol class=\"breadcrumb small mb-2\">
                    <li class=\"breadcrumb-item\"><a class=\"link-warning\" href=\"";
        // line 12
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_index");
        yield "\">Directors</a></li>
                    <li class=\"breadcrumb-item active text-white-50\" aria-current=\"page\">";
        // line 13
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 13, $this->source); })()), "name", [], "any", false, false, false, 13), "html", null, true);
        yield "</li>
                </ol>
            </nav>
            <div class=\"d-flex flex-wrap align-items-center gap-3 mb-3\">
                ";
        // line 17
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => ["displayName" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 17, $this->source); })()), "name", [], "any", false, false, false, 17), "avatarFilename" => null], "size" => 72]);
        yield "
                <div>
                    <h1 class=\"display-6 fw-bold mb-0\">";
        // line 19
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 19, $this->source); })()), "name", [], "any", false, false, false, 19), "html", null, true);
        yield "</h1>
                    ";
        // line 20
        if ((($tmp = (isset($context["span"]) || array_key_exists("span", $context) ? $context["span"] : (function () { throw new RuntimeError('Variable "span" does not exist.', 20, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<div class=\"opacity-75 font-mono small\">Director &middot; ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["span"]) || array_key_exists("span", $context) ? $context["span"] : (function () { throw new RuntimeError('Variable "span" does not exist.', 20, $this->source); })()), 0, [], "array", false, false, false, 20), "html", null, true);
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["span"]) || array_key_exists("span", $context) ? $context["span"] : (function () { throw new RuntimeError('Variable "span" does not exist.', 20, $this->source); })()), 0, [], "array", false, false, false, 20) != CoreExtension::getAttribute($this->env, $this->source, (isset($context["span"]) || array_key_exists("span", $context) ? $context["span"] : (function () { throw new RuntimeError('Variable "span" does not exist.', 20, $this->source); })()), 1, [], "array", false, false, false, 20))) ? ($this->escaper->escape((" to " . CoreExtension::getAttribute($this->env, $this->source, (isset($context["span"]) || array_key_exists("span", $context) ? $context["span"] : (function () { throw new RuntimeError('Variable "span" does not exist.', 20, $this->source); })()), 1, [], "array", false, false, false, 20)), "html", null, true)) : (""));
            yield "</div>";
        }
        // line 21
        yield "                </div>
            </div>

            <div class=\"stat-tiles mb-3\" style=\"max-width: 46rem\">
                <div class=\"stat-tile\"><div class=\"stat-tile__value\">";
        // line 25
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 25, $this->source); })()), "directedMovies", [], "any", false, false, false, 25)), "html", null, true);
        yield "</div><div class=\"stat-tile__label\">Films here</div></div>
                <div class=\"stat-tile\">
                    <div class=\"stat-tile__value\">";
        // line 27
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 27, $this->source); })()), "isEmpty", [], "any", false, false, false, 27)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("n/a") : ($this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 27, $this->source); })()), "average", [], "any", false, false, false, 27), 1), "html", null, true)));
        yield "</div>
                    <div class=\"stat-tile__label\">Director rating (";
        // line 28
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 28, $this->source); })()), "count", [], "any", false, false, false, 28), "html", null, true);
        yield ")</div>
                </div>
                <div class=\"stat-tile\">
                    <div class=\"stat-tile__value\">";
        // line 31
        yield (string) (((null === (isset($context["film_average"]) || array_key_exists("film_average", $context) ? $context["film_average"] : (function () { throw new RuntimeError('Variable "film_average" does not exist.', 31, $this->source); })()))) ? ("n/a") : ($this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["film_average"]) || array_key_exists("film_average", $context) ? $context["film_average"] : (function () { throw new RuntimeError('Variable "film_average" does not exist.', 31, $this->source); })()), 1), "html", null, true)));
        yield "</div>
                    <div class=\"stat-tile__label\">Avg film rating</div>
                </div>
            </div>

            <div class=\"d-flex flex-wrap gap-2\">
                ";
        // line 37
        if ((($tmp = (isset($context["my_review"]) || array_key_exists("my_review", $context) ? $context["my_review"] : (function () { throw new RuntimeError('Variable "my_review" does not exist.', 37, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 38
            yield "                    <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["my_review"]) || array_key_exists("my_review", $context) ? $context["my_review"] : (function () { throw new RuntimeError('Variable "my_review" does not exist.', 38, $this->source); })()), "id", [], "any", false, false, false, 38)]), "html", null, true);
            yield "\" class=\"btn btn-warning\">Edit your director review</a>
                ";
        } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 40
            yield "                    <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 40, $this->source); })()), "slug", [], "any", false, false, false, 40)]), "html", null, true);
            yield "\" class=\"btn btn-warning\">Review this director</a>
                ";
        } else {
            // line 42
            yield "                    <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-warning\">Log in to review</a>
                ";
        }
        // line 44
        yield "                <a href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["q" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 44, $this->source); })()), "name", [], "any", false, false, false, 44)]), "html", null, true);
        yield "\" class=\"btn btn-outline-light\">Search their films</a>
            </div>
        </div>
    </section>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 50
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

        // line 51
        yield "    <section class=\"mb-5\" aria-labelledby=\"films-heading\">
        <h2 id=\"films-heading\" class=\"h4 mb-3\">Filmography on ";
        // line 52
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 52, $this->source); })()), "html", null, true);
        yield "</h2>
        <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
            ";
        // line 54
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 54, $this->source); })()), "directedMovies", [], "any", false, false, false, 54));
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
        foreach ($context['_seq'] as $context["_key"] => $context["movie"]) {
            // line 55
            yield "                <div class=\"col\">";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_movie_card.html.twig", ["movie" => $context["movie"]]);
            yield "</div>
            ";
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
        unset($context['_seq'], $context['_key'], $context['movie'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 57
        yield "        </div>
        ";
        // line 58
        $context["collaborators"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 58, $this->source); })()), "frequentCollaborators", [], "any", false, false, false, 58);
        // line 59
        yield "        ";
        if ((($tmp = (isset($context["collaborators"]) || array_key_exists("collaborators", $context) ? $context["collaborators"] : (function () { throw new RuntimeError('Variable "collaborators" does not exist.', 59, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 60
            yield "            <p class=\"small mt-3 mb-0\">
                <span class=\"text-body-secondary\">Frequent collaborators:</span>
                ";
            // line 62
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["collaborators"]) || array_key_exists("collaborators", $context) ? $context["collaborators"] : (function () { throw new RuntimeError('Variable "collaborators" does not exist.', 62, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                yield "<a href=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["q" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "person", [], "any", false, false, false, 62), "name", [], "any", false, false, false, 62)]), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "person", [], "any", false, false, false, 62), "name", [], "any", false, false, false, 62), "html", null, true);
                yield "</a> <span class=\"font-mono text-body-secondary\">[";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "films", [], "any", false, false, false, 62), "html", null, true);
                yield "]</span>";
                yield (string) (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (", ") : (""));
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
            unset($context['_seq'], $context['_key'], $context['c'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 63
            yield "            </p>
        ";
        }
        // line 65
        yield "    </section>

    <div class=\"row g-4\">
        <aside class=\"col-lg-4 order-lg-2\" aria-labelledby=\"director-rating-heading\">
            <div class=\"rating-panel\">
                <h2 id=\"director-rating-heading\" class=\"h5\">Rating as a director</h2>
                ";
        // line 71
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 71, $this->source); })()), "isEmpty", [], "any", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 72
            yield "                    <p class=\"text-body-secondary mb-0\">No director reviews yet. Yours could be the first.</p>
                ";
        } else {
            // line 74
            yield "                    <div class=\"d-flex align-items-center gap-3 mb-2\">
                        <span class=\"rating-big\">";
            // line 75
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 75, $this->source); })()), "average", [], "any", false, false, false, 75), 1), "html", null, true);
            yield "</span>
                        <div>
                            ";
            // line 77
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 77, $this->source); })()), "average", [], "any", false, false, false, 77), ["size" => "lg"]);
            yield "
                            <div class=\"small text-body-secondary\">";
            // line 78
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 78, $this->source); })()), "count", [], "any", false, false, false, 78), "html", null, true);
            yield " ";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 78, $this->source); })()), "count", [], "any", false, false, false, 78) == 1)) ? ("review") : ("reviews"));
            yield "</div>
                        </div>
                    </div>
                    ";
            // line 81
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderSummary($this->env, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 81, $this->source); })()));
            yield "
                ";
        }
        // line 83
        yield "                <p class=\"small text-body-secondary mt-3 mb-0\">This rates the director\x27s work as a whole. Each film keeps its own audience rating.</p>
            </div>
        </aside>

        <section class=\"col-lg-8 order-lg-1\" aria-labelledby=\"director-reviews-heading\">
            <h2 id=\"director-reviews-heading\" class=\"h4 mb-3\">Director reviews</h2>
            ";
        // line 89
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 89, $this->source); })()));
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
            // line 90
            yield "                ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "director/_director_review_card.html.twig", ["review" => $context["review"]]);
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
        // line 91
        if (!$context['_iterated']) {
            // line 92
            yield "                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5\">Nobody has reviewed ";
            // line 93
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 93, $this->source); })()), "name", [], "any", false, false, false, 93), "html", null, true);
            yield " as a director yet.</p>
                    ";
            // line 94
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<a class=\"btn btn-warning\" href=\"";
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 94, $this->source); })()), "slug", [], "any", false, false, false, 94)]), "html", null, true);
                yield "\">Write the first one</a>";
            }
            // line 95
            yield "                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['review'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 97
        yield "            <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Director review pages\">";
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 97, $this->source); })()));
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
        return "director/show.html.twig";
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
        return array (  450 => 97,  442 => 95,  436 => 94,  432 => 93,  429 => 92,  427 => 91,  412 => 90,  394 => 89,  386 => 83,  381 => 81,  373 => 78,  369 => 77,  364 => 75,  361 => 74,  357 => 72,  355 => 71,  347 => 65,  343 => 63,  305 => 62,  301 => 60,  298 => 59,  296 => 58,  293 => 57,  275 => 55,  258 => 54,  253 => 52,  250 => 51,  237 => 50,  220 => 44,  214 => 42,  208 => 40,  202 => 38,  200 => 37,  191 => 31,  185 => 28,  181 => 27,  176 => 25,  170 => 21,  163 => 20,  159 => 19,  154 => 17,  147 => 13,  143 => 12,  137 => 8,  134 => 7,  121 => 6,  95 => 4,  71 => 3,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ director.name }}: director{% endblock %}
{% block meta_description %}{{ director.name }}: films on {{ site_name }} and member reviews of their work as a director.{% endblock %}

{% block hero %}
    {% set span = director.directingSpan %}
    <section class=\"director-hero\">
        <div class=\"container py-4 py-lg-5\">
            <nav aria-label=\"breadcrumb\">
                <ol class=\"breadcrumb small mb-2\">
                    <li class=\"breadcrumb-item\"><a class=\"link-warning\" href=\"{{ path(\x27app_director_index\x27) }}\">Directors</a></li>
                    <li class=\"breadcrumb-item active text-white-50\" aria-current=\"page\">{{ director.name }}</li>
                </ol>
            </nav>
            <div class=\"d-flex flex-wrap align-items-center gap-3 mb-3\">
                {{ include(\x27_partials/_avatar.html.twig\x27, {user: {displayName: director.name, avatarFilename: null}, size: 72}) }}
                <div>
                    <h1 class=\"display-6 fw-bold mb-0\">{{ director.name }}</h1>
                    {% if span %}<div class=\"opacity-75 font-mono small\">Director &middot; {{ span[0] }}{{ span[0] != span[1] ? \x27 to \x27 ~ span[1] }}</div>{% endif %}
                </div>
            </div>

            <div class=\"stat-tiles mb-3\" style=\"max-width: 46rem\">
                <div class=\"stat-tile\"><div class=\"stat-tile__value\">{{ director.directedMovies|length }}</div><div class=\"stat-tile__label\">Films here</div></div>
                <div class=\"stat-tile\">
                    <div class=\"stat-tile__value\">{{ summary.isEmpty ? \x27n/a\x27 : summary.average|number_format(1) }}</div>
                    <div class=\"stat-tile__label\">Director rating ({{ summary.count }})</div>
                </div>
                <div class=\"stat-tile\">
                    <div class=\"stat-tile__value\">{{ film_average is null ? \x27n/a\x27 : film_average|number_format(1) }}</div>
                    <div class=\"stat-tile__label\">Avg film rating</div>
                </div>
            </div>

            <div class=\"d-flex flex-wrap gap-2\">
                {% if my_review %}
                    <a href=\"{{ path(\x27app_director_review_edit\x27, {id: my_review.id}) }}\" class=\"btn btn-warning\">Edit your director review</a>
                {% elseif is_granted(\x27ROLE_USER\x27) %}
                    <a href=\"{{ path(\x27app_director_review_new\x27, {slug: director.slug}) }}\" class=\"btn btn-warning\">Review this director</a>
                {% else %}
                    <a href=\"{{ path(\x27app_login\x27) }}\" class=\"btn btn-warning\">Log in to review</a>
                {% endif %}
                <a href=\"{{ path(\x27app_movie_index\x27, {q: director.name}) }}\" class=\"btn btn-outline-light\">Search their films</a>
            </div>
        </div>
    </section>
{% endblock %}

{% block body %}
    <section class=\"mb-5\" aria-labelledby=\"films-heading\">
        <h2 id=\"films-heading\" class=\"h4 mb-3\">Filmography on {{ site_name }}</h2>
        <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
            {% for movie in director.directedMovies %}
                <div class=\"col\">{{ include(\x27_partials/_movie_card.html.twig\x27, {movie: movie}) }}</div>
            {% endfor %}
        </div>
        {% set collaborators = director.frequentCollaborators %}
        {% if collaborators %}
            <p class=\"small mt-3 mb-0\">
                <span class=\"text-body-secondary\">Frequent collaborators:</span>
                {% for c in collaborators %}<a href=\"{{ path(\x27app_movie_index\x27, {q: c.person.name}) }}\">{{ c.person.name }}</a> <span class=\"font-mono text-body-secondary\">[{{ c.films }}]</span>{{ not loop.last ? \x27, \x27 }}{% endfor %}
            </p>
        {% endif %}
    </section>

    <div class=\"row g-4\">
        <aside class=\"col-lg-4 order-lg-2\" aria-labelledby=\"director-rating-heading\">
            <div class=\"rating-panel\">
                <h2 id=\"director-rating-heading\" class=\"h5\">Rating as a director</h2>
                {% if summary.isEmpty %}
                    <p class=\"text-body-secondary mb-0\">No director reviews yet. Yours could be the first.</p>
                {% else %}
                    <div class=\"d-flex align-items-center gap-3 mb-2\">
                        <span class=\"rating-big\">{{ summary.average|number_format(1) }}</span>
                        <div>
                            {{ awd_rating_stars(summary.average, {size: \x27lg\x27}) }}
                            <div class=\"small text-body-secondary\">{{ summary.count }} {{ summary.count == 1 ? \x27review\x27 : \x27reviews\x27 }}</div>
                        </div>
                    </div>
                    {{ awd_rating_summary(summary) }}
                {% endif %}
                <p class=\"small text-body-secondary mt-3 mb-0\">This rates the director\x27s work as a whole. Each film keeps its own audience rating.</p>
            </div>
        </aside>

        <section class=\"col-lg-8 order-lg-1\" aria-labelledby=\"director-reviews-heading\">
            <h2 id=\"director-reviews-heading\" class=\"h4 mb-3\">Director reviews</h2>
            {% for review in reviews %}
                {{ include(\x27director/_director_review_card.html.twig\x27, {review: review}) }}
            {% else %}
                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5\">Nobody has reviewed {{ director.name }} as a director yet.</p>
                    {% if is_granted(\x27ROLE_USER\x27) %}<a class=\"btn btn-warning\" href=\"{{ path(\x27app_director_review_new\x27, {slug: director.slug}) }}\">Write the first one</a>{% endif %}
                </div>
            {% endfor %}
            <nav class=\"mt-3 d-flex justify-content-center\" aria-label=\"Director review pages\">{{ knp_pagination_render(reviews) }}</nav>
        </section>
    </div>
{% endblock %}
", "director/show.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\director\\show.html.twig");
    }
}
