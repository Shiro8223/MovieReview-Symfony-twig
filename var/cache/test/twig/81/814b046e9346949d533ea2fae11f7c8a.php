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

/* movie/index.html.twig */
class __TwigTemplate_c51398b3cdb44266b3f3b8b47ccf66d0 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/index.html.twig"));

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

        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 3, $this->source); })()), "q", [], "any", false, false, false, 3)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(("Search: " . CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 3, $this->source); })()), "q", [], "any", false, false, false, 3)), "html", null, true)) : ("Browse movies"));
        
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
        yield "    ";
        $context["genre_counts"] = [];
        // line 7
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 7, $this->source); })()), "genres", [], "any", false, false, false, 7));
        foreach ($context['_seq'] as $context["_key"] => $context["g"]) {
            $context["genre_counts"] = Twig\Extension\CoreExtension::merge((isset($context["genre_counts"]) || array_key_exists("genre_counts", $context) ? $context["genre_counts"] : (function () { throw new RuntimeError('Variable "genre_counts" does not exist.', 7, $this->source); })()), [ (string)CoreExtension::getAttribute($this->env, $this->source, $context["g"], "slug", [], "any", false, false, false, 7) => CoreExtension::getAttribute($this->env, $this->source, $context["g"], "count", [], "any", false, false, false, 7)]);
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['g'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 8
        yield "    ";
        $context["query"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "request", [], "any", false, false, false, 8), "query", [], "any", false, false, false, 8), "all", [], "any", false, false, false, 8);
        // line 9
        yield "    ";
        $context["rt"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 9, $this->source); })()), "runtimeBounds", [], "any", false, false, false, 9);
        // line 10
        yield "    ";
        $context["rt_step"] = Twig\Extension\CoreExtension::constant("App\\Search\\MovieSearchCriteria::RUNTIME_STEP");
        // line 11
        yield "    ";
        $context["rt_top"] = Twig\Extension\CoreExtension::constant("App\\Search\\MovieSearchCriteria::RUNTIME_SLIDER_MAX");
        // line 12
        yield "    ";
        $context["rt_min"] = (((($tmp = (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 12, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 12, $this->source); })()), 0, [], "array", false, false, false, 12)) : (0));
        // line 13
        yield "    ";
        $context["rt_max"] = (((($tmp = (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 13, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((((CoreExtension::getAttribute($this->env, $this->source, ($context["rt"] ?? null), 1, [], "array", true, true, false, 13) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 13, $this->source); })()), 1, [], "array", false, false, false, 13)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 13, $this->source); })()), 1, [], "array", false, false, false, 13)) : ((isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 13, $this->source); })())))) : (0));
        // line 14
        yield "
    <div class=\"row g-4\">
        ";
        // line 17
        yield "        <aside class=\"col-lg-3\" aria-labelledby=\"filters-heading\">
            ";
        // line 18
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), 'form_start', ["attr" => ["class" => "facets", "data-controller" => "autosubmit", "id" => "search-form"]]);
        yield "
                ";
        // line 20
        yield "                <div class=\"facets__head\">
                    <h2 id=\"filters-heading\" class=\"h6 mb-0\">Filters</h2>
                    <div class=\"d-flex gap-2\">
                        ";
        // line 23
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 23, $this->source); })()), "hasFilters", [], "any", false, false, false, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "                            <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index");
            yield "\" class=\"btn btn-sm btn-quiet\">Clear all</a>
                        ";
        }
        // line 26
        yield "                        <button type=\"submit\" class=\"btn btn-sm btn-warning\">Apply filters</button>
                    </div>
                </div>

                ";
        // line 30
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "q", [], "any", false, false, false, 30), 'row');
        yield "

                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Average rating</legend>
                    <div class=\"facet-stars\" data-action=\"change->autosubmit#submit\">";
        // line 34
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "rating", [], "any", false, false, false, 34), 'widget');
        yield "</div>
                    <p class=\"small mb-0 facet-note\" id=\"rating-status\">
                        ";
        // line 36
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 36, $this->source); })()), "rating", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "                            <strong>";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 37, $this->source); })()), "rating", [], "any", false, false, false, 37) == 5)) ? ("5 stars only") : ($this->escaper->escape((CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 37, $this->source); })()), "rating", [], "any", false, false, false, 37) . " stars and up"), "html", null, true)));
            yield "</strong>
                            &middot; ";
            // line 38
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["facets"] ?? null), "ratings", [], "any", false, true, false, 38), CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 38, $this->source); })()), "rating", [], "any", false, false, false, 38), [], "array", true, true, false, 38) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 38, $this->source); })()), "ratings", [], "any", false, false, false, 38), CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 38, $this->source); })()), "rating", [], "any", false, false, false, 38), [], "array", false, false, false, 38)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 38, $this->source); })()), "ratings", [], "any", false, false, false, 38), CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 38, $this->source); })()), "rating", [], "any", false, false, false, 38), [], "array", false, false, false, 38), "html", null, true)) : (0));
            yield " films
                            &middot; <a href=\"";
            // line 39
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->getChecker()->isSandboxed($this->source), (isset($context["query"]) || array_key_exists("query", $context) ? $context["query"] : (function () { throw new RuntimeError('Variable "query" does not exist.', 39, $this->source); })()), function ($__v__, $__k__) use ($context, $macros) { $context["v"] = $__v__; $context["k"] = $__k__; return (((isset($context["k"]) || array_key_exists("k", $context) ? $context["k"] : (function () { throw new RuntimeError('Variable "k" does not exist.', 39, $this->source); })()) != "rating") && ((isset($context["k"]) || array_key_exists("k", $context) ? $context["k"] : (function () { throw new RuntimeError('Variable "k" does not exist.', 39, $this->source); })()) != "page")); })), "html", null, true);
            yield "\">clear</a>
                        ";
        } else {
            // line 41
            yield "                            Any rating. Click a star to filter.
                        ";
        }
        // line 43
        yield "                    </p>
                </fieldset>

                ";
        // line 51
        yield "                <fieldset class=\"facet\" data-controller=\"range-slider\"
                          data-range-slider-max-value=\"";
        // line 52
        yield (string) $this->escaper->escape((isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 52, $this->source); })()), "html", null, true);
        yield "\" data-range-slider-step-value=\"";
        yield (string) $this->escaper->escape((isset($context["rt_step"]) || array_key_exists("rt_step", $context) ? $context["rt_step"] : (function () { throw new RuntimeError('Variable "rt_step" does not exist.', 52, $this->source); })()), "html", null, true);
        yield "\">
                    <legend class=\"facet__title\">Running time</legend>
                    ";
        // line 54
        $context["max_band"] = max(Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 54, $this->source); })()), "runtimes", [], "any", false, false, false, 54), [1]));
        // line 55
        yield "                    <div class=\"rt-histogram\" aria-hidden=\"true\">
                        ";
        // line 56
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 56, $this->source); })()), "runtimes", [], "any", false, false, false, 56));
        foreach ($context['_seq'] as $context["start"] => $context["n"]) {
            // line 57
            yield "                            <span class=\"rt-histogram__bar ";
            yield (string) (((((($tmp = (isset($context["rt"]) || array_key_exists("rt", $context) ? $context["rt"] : (function () { throw new RuntimeError('Variable "rt" does not exist.', 57, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) && (($context["start"] + (isset($context["rt_step"]) || array_key_exists("rt_step", $context) ? $context["rt_step"] : (function () { throw new RuntimeError('Variable "rt_step" does not exist.', 57, $this->source); })())) > (isset($context["rt_min"]) || array_key_exists("rt_min", $context) ? $context["rt_min"] : (function () { throw new RuntimeError('Variable "rt_min" does not exist.', 57, $this->source); })()))) && ($context["start"] < (isset($context["rt_max"]) || array_key_exists("rt_max", $context) ? $context["rt_max"] : (function () { throw new RuntimeError('Variable "rt_max" does not exist.', 57, $this->source); })())))) ? ("is-in") : (""));
            yield "\"
                                  data-range-slider-target=\"bar\" data-start=\"";
            // line 58
            yield (string) $this->escaper->escape($context["start"], "html", null, true);
            yield "\" style=\"height: ";
            yield (string) $this->escaper->escape(max(8, Twig\Extension\CoreExtension::round((($context["n"] / (isset($context["max_band"]) || array_key_exists("max_band", $context) ? $context["max_band"] : (function () { throw new RuntimeError('Variable "max_band" does not exist.', 58, $this->source); })())) * 100))), "html", null, true);
            yield "%\"
                                  title=\"";
            // line 59
            yield (string) $this->escaper->escape($context["n"], "html", null, true);
            yield " films\"></span>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['start'], $context['n'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 61
        yield "                    </div>
                    <div class=\"dual-range\" data-range-slider-target=\"track\"
                         style=\"--lo: ";
        // line 63
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::round((((isset($context["rt_min"]) || array_key_exists("rt_min", $context) ? $context["rt_min"] : (function () { throw new RuntimeError('Variable "rt_min" does not exist.', 63, $this->source); })()) / (isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 63, $this->source); })())) * 100), 2), "html", null, true);
        yield "%; --hi: ";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::round((((isset($context["rt_max"]) || array_key_exists("rt_max", $context) ? $context["rt_max"] : (function () { throw new RuntimeError('Variable "rt_max" does not exist.', 63, $this->source); })()) / (isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 63, $this->source); })())) * 100), 2), "html", null, true);
        yield "%\">
                        <div class=\"dual-range__track\"><div class=\"dual-range__fill\"></div></div>
                        <label class=\"visually-hidden\" for=\"rtmin\">Shortest running time</label>
                        <input type=\"range\" id=\"rtmin\" name=\"rtmin\" class=\"dual-range__input dual-range__input--min\"
                               min=\"0\" max=\"";
        // line 67
        yield (string) $this->escaper->escape((isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 67, $this->source); })()), "html", null, true);
        yield "\" step=\"";
        yield (string) $this->escaper->escape((isset($context["rt_step"]) || array_key_exists("rt_step", $context) ? $context["rt_step"] : (function () { throw new RuntimeError('Variable "rt_step" does not exist.', 67, $this->source); })()), "html", null, true);
        yield "\" value=\"";
        yield (string) $this->escaper->escape((isset($context["rt_min"]) || array_key_exists("rt_min", $context) ? $context["rt_min"] : (function () { throw new RuntimeError('Variable "rt_min" does not exist.', 67, $this->source); })()), "html", null, true);
        yield "\"
                               data-range-slider-target=\"min\" data-action=\"input->range-slider#update change->autosubmit#submit\">
                        <label class=\"visually-hidden\" for=\"rtmax\">Longest running time</label>
                        <input type=\"range\" id=\"rtmax\" name=\"rtmax\" class=\"dual-range__input dual-range__input--max\"
                               min=\"0\" max=\"";
        // line 71
        yield (string) $this->escaper->escape((isset($context["rt_top"]) || array_key_exists("rt_top", $context) ? $context["rt_top"] : (function () { throw new RuntimeError('Variable "rt_top" does not exist.', 71, $this->source); })()), "html", null, true);
        yield "\" step=\"";
        yield (string) $this->escaper->escape((isset($context["rt_step"]) || array_key_exists("rt_step", $context) ? $context["rt_step"] : (function () { throw new RuntimeError('Variable "rt_step" does not exist.', 71, $this->source); })()), "html", null, true);
        yield "\" value=\"";
        yield (string) $this->escaper->escape((isset($context["rt_max"]) || array_key_exists("rt_max", $context) ? $context["rt_max"] : (function () { throw new RuntimeError('Variable "rt_max" does not exist.', 71, $this->source); })()), "html", null, true);
        yield "\"
                               data-range-slider-target=\"max\" data-action=\"input->range-slider#update change->autosubmit#submit\">
                    </div>
                    <div class=\"dual-range__scale\" aria-hidden=\"true\"><span>0</span><span>1h</span><span>2h</span><span>3h</span><span>4h+</span></div>
                    <output class=\"small facet-note d-block\" for=\"rtmin rtmax\" data-range-slider-target=\"output\">";
        // line 75
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, ($context["criteria"] ?? null), "runtimeLabel", [], "any", true, true, false, 75) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 75, $this->source); })()), "runtimeLabel", [], "any", false, false, false, 75)))) ? ($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 75, $this->source); })()), "runtimeLabel", [], "any", false, false, false, 75), "html", null, true)) : ("Any length. Drag the right handle first."));
        yield "</output>
                    ";
        // line 76
        CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "rtmin", [], "any", false, false, false, 76), "setRendered", [], "method", false, false, false, 76);
        CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "rtmax", [], "any", false, false, false, 76), "setRendered", [], "method", false, false, false, 76);
        // line 77
        yield "                </fieldset>

                ";
        // line 85
        yield "                ";
        // line 89
        yield "                ";
        $context["any_genre"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 89, $this->source); })()), "genres", [], "any", false, false, false, 89)) > 0);
        // line 90
        yield "                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Genre</legend>
                    ";
        // line 92
        if ((($tmp = (isset($context["any_genre"]) || array_key_exists("any_genre", $context) ? $context["any_genre"] : (function () { throw new RuntimeError('Variable "any_genre" does not exist.', 92, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<p class=\"small facet-note mt-0 mb-2\" id=\"genre-help\">Showing genres that also appear in these films. Tick another to narrow down.</p>";
        }
        // line 93
        yield "                    <div class=\"gpills\" ";
        yield (string) (((($tmp = (isset($context["any_genre"]) || array_key_exists("any_genre", $context) ? $context["any_genre"] : (function () { throw new RuntimeError('Variable "any_genre" does not exist.', 93, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("aria-describedby=\"genre-help\"") : (""));
        yield ">
                        ";
        // line 94
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["selected", "others"]);
        foreach ($context['_seq'] as $context["_key"] => $context["pass"]) {
            // line 95
            yield "                            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 95, $this->source); })()), "genres", [], "any", false, false, false, 95));
            foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                // line 96
                yield "                                ";
                $context["count"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["genre_counts"] ?? null), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 96), "value", [], "any", false, false, false, 96), [], "array", true, true, false, 96) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["genre_counts"]) || array_key_exists("genre_counts", $context) ? $context["genre_counts"] : (function () { throw new RuntimeError('Variable "genre_counts" does not exist.', 96, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 96), "value", [], "any", false, false, false, 96), [], "array", false, false, false, 96)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["genre_counts"]) || array_key_exists("genre_counts", $context) ? $context["genre_counts"] : (function () { throw new RuntimeError('Variable "genre_counts" does not exist.', 96, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 96), "value", [], "any", false, false, false, 96), [], "array", false, false, false, 96)) : (0));
                // line 97
                yield "                                ";
                if (((($context["pass"] == "selected") == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 97), "checked", [], "any", false, false, false, 97)) && ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 97), "checked", [], "any", false, false, false, 97)) && $tmp instanceof Markup ? (string) $tmp : $tmp) || ((isset($context["count"]) || array_key_exists("count", $context) ? $context["count"] : (function () { throw new RuntimeError('Variable "count" does not exist.', 97, $this->source); })()) > 0)))) {
                    // line 98
                    yield "                                    <div class=\"gpill\">
                                        <input type=\"checkbox\" class=\"gpill__input\" id=\"";
                    // line 99
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 99), "id", [], "any", false, false, false, 99), "html", null, true);
                    yield "\" name=\"";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 99), "full_name", [], "any", false, false, false, 99), "html", null, true);
                    yield "\"
                                               value=\"";
                    // line 100
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 100), "value", [], "any", false, false, false, 100), "html", null, true);
                    yield "\" ";
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 100), "checked", [], "any", false, false, false, 100)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("checked") : (""));
                    yield " data-action=\"autosubmit#submit\">
                                        <label class=\"gpill__label\" for=\"";
                    // line 101
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 101), "id", [], "any", false, false, false, 101), "html", null, true);
                    yield "\">
                                            <span class=\"gpill__name\">";
                    // line 102
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 102), "label", [], "any", false, false, false, 102), "html", null, true);
                    yield "</span><span class=\"gpill__count\">";
                    yield (string) $this->escaper->escape((isset($context["count"]) || array_key_exists("count", $context) ? $context["count"] : (function () { throw new RuntimeError('Variable "count" does not exist.', 102, $this->source); })()), "html", null, true);
                    yield "<span class=\"visually-hidden\"> films</span></span>
                                        </label>
                                    </div>
                                ";
                }
                // line 106
                yield "                                ";
                CoreExtension::getAttribute($this->env, $this->source, $context["child"], "setRendered", [], "method", false, false, false, 106);
                // line 107
                yield "                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 108
            yield "                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['pass'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 109
        yield "                    </div>
                    ";
        // line 110
        CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 110, $this->source); })()), "genres", [], "any", false, false, false, 110), "setRendered", [], "method", false, false, false, 110);
        // line 111
        yield "                </fieldset>

                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Decade</legend>
                    <label class=\"visually-hidden\" for=\"";
        // line 115
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 115, $this->source); })()), "decade", [], "any", false, false, false, 115), "vars", [], "any", false, false, false, 115), "id", [], "any", false, false, false, 115), "html", null, true);
        yield "\">Decade</label>
                    ";
        // line 116
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 116, $this->source); })()), "decade", [], "any", false, false, false, 116), 'widget', ["attr" => ["data-action" => "autosubmit#submit"]]);
        yield "
                    ";
        // line 117
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 117, $this->source); })()), "decades", [], "any", false, false, false, 117)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 118
            yield "                        <div class=\"decade-bars mt-2\" aria-hidden=\"true\">
                            ";
            // line 119
            $context["max_decade"] = max(CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 119, $this->source); })()), "decades", [], "any", false, false, false, 119));
            // line 120
            yield "                            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["facets"]) || array_key_exists("facets", $context) ? $context["facets"] : (function () { throw new RuntimeError('Variable "facets" does not exist.', 120, $this->source); })()), "decades", [], "any", false, false, false, 120));
            foreach ($context['_seq'] as $context["decade"] => $context["n"]) {
                // line 121
                yield "                                <div class=\"decade-bars__row\"><span>";
                yield (string) $this->escaper->escape($context["decade"], "html", null, true);
                yield "s</span>
                                    <span class=\"decade-bars__bar\" style=\"width: ";
                // line 122
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::round((($context["n"] / (isset($context["max_decade"]) || array_key_exists("max_decade", $context) ? $context["max_decade"] : (function () { throw new RuntimeError('Variable "max_decade" does not exist.', 122, $this->source); })())) * 100)), "html", null, true);
                yield "%\"></span><span>";
                yield (string) $this->escaper->escape($context["n"], "html", null, true);
                yield "</span></div>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['decade'], $context['n'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 124
            yield "                        </div>
                    ";
        }
        // line 126
        yield "                </fieldset>

                ";
        // line 128
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 128, $this->source); })()), "sort", [], "any", false, false, false, 128), 'row', ["attr" => ["data-action" => "autosubmit#submit"]]);
        yield "
            ";
        // line 129
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 129, $this->source); })()), 'form_end');
        yield "
        </aside>

        ";
        // line 133
        yield "        <section class=\"col-lg-9\" aria-labelledby=\"results-heading\">
            <div class=\"results-bar mb-3\">
                <div>
                    <h1 id=\"results-heading\" class=\"h3 mb-0\">
                        ";
        // line 137
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 137, $this->source); })()), "q", [], "any", false, false, false, 137)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "Results for \"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 137, $this->source); })()), "q", [], "any", false, false, false, 137), "html", null, true);
            yield "\"";
        } else {
            yield "Browse movies";
        }
        // line 138
        yield "                    </h1>
                    <span class=\"text-body-secondary small\" role=\"status\">";
        // line 139
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 139, $this->source); })()), "totalItemCount", [], "any", false, false, false, 139), "html", null, true);
        yield " ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 139, $this->source); })()), "totalItemCount", [], "any", false, false, false, 139) == 1)) ? ("film") : ("films"));
        yield " found</span>
                </div>
                <nav aria-label=\"Results pages\">";
        // line 141
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 141, $this->source); })()));
        yield "</nav>
            </div>

            ";
        // line 144
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 144, $this->source); })()), "hasFilters", [], "any", false, false, false, 144)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 145
            yield "                <ul class=\"active-filters list-unstyled mb-3 d-flex flex-wrap gap-2\" aria-label=\"Active filters\">
                    ";
            // line 146
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 146, $this->source); })()), "q", [], "any", false, false, false, 146)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<li class=\"chip\">\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 146, $this->source); })()), "q", [], "any", false, false, false, 146), "html", null, true);
                yield "\"</li>";
            }
            // line 147
            yield "                    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 147, $this->source); })()), "genres", [], "any", false, false, false, 147));
            foreach ($context['_seq'] as $context["_key"] => $context["genre"]) {
                yield "<li class=\"chip\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["genre"], "name", [], "any", false, false, false, 147), "html", null, true);
                yield "</li>";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['genre'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 148
            yield "                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 148, $this->source); })()), "rating", [], "any", false, false, false, 148)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<li class=\"chip\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 148, $this->source); })()), "rating", [], "any", false, false, false, 148), "html", null, true);
                yield "★";
                yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 148, $this->source); })()), "rating", [], "any", false, false, false, 148) < 5)) ? (" and up") : (""));
                yield "</li>";
            }
            // line 149
            yield "                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 149, $this->source); })()), "runtimeLabel", [], "any", false, false, false, 149)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<li class=\"chip\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 149, $this->source); })()), "runtimeLabel", [], "any", false, false, false, 149), "html", null, true);
                yield "</li>";
            }
            // line 150
            yield "                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 150, $this->source); })()), "decade", [], "any", false, false, false, 150)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<li class=\"chip\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 150, $this->source); })()), "decade", [], "any", false, false, false, 150), "html", null, true);
                yield "s</li>";
            }
            // line 151
            yield "                </ul>
            ";
        }
        // line 153
        yield "
            <div class=\"row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3\">
                ";
        // line 157
        yield "                <div class=\"col\">";
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_add_movie_card.html.twig", ["title" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 157, $this->source); })()), "q", [], "any", false, false, false, 157)]);
        yield "</div>
                ";
        // line 158
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 158, $this->source); })()));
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
            // line 159
            yield "                    <div class=\"col\">";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_movie_card.html.twig");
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
        // line 161
        yield "            </div>

            ";
        // line 163
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 163, $this->source); })()), "totalItemCount", [], "any", false, false, false, 163) == 0)) {
            // line 164
            yield "                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5 mb-2\">No films match those filters.</p>
                    ";
            // line 166
            if (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 166, $this->source); })()), "q", [], "any", false, false, false, 166)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && (($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                // line 167
                yield "                        <p class=\"mb-3\">Is \"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 167, $this->source); })()), "q", [], "any", false, false, false, 167), "html", null, true);
                yield "\" missing from ";
                yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 167, $this->source); })()), "html", null, true);
                yield "?</p>
                        <a href=\"";
                // line 168
                yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_new", ["title" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 168, $this->source); })()), "q", [], "any", false, false, false, 168)]), "html", null, true);
                yield "\" class=\"btn btn-warning\">Add \"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 168, $this->source); })()), "q", [], "any", false, false, false, 168), "html", null, true);
                yield "\"</a>
                    ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source,             // line 169
(isset($context["criteria"]) || array_key_exists("criteria", $context) ? $context["criteria"] : (function () { throw new RuntimeError('Variable "criteria" does not exist.', 169, $this->source); })()), "q", [], "any", false, false, false, 169)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 170
                yield "                        <p><a href=\"";
                yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
                yield "\">Log in</a> to add a missing film.</p>
                    ";
            }
            // line 172
            yield "                </div>
            ";
        }
        // line 174
        yield "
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
        return "movie/index.html.twig";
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
        return array (  594 => 174,  590 => 172,  584 => 170,  582 => 169,  576 => 168,  569 => 167,  567 => 166,  563 => 164,  561 => 163,  557 => 161,  539 => 159,  522 => 158,  517 => 157,  513 => 153,  509 => 151,  502 => 150,  495 => 149,  486 => 148,  473 => 147,  467 => 146,  464 => 145,  462 => 144,  456 => 141,  449 => 139,  446 => 138,  438 => 137,  432 => 133,  426 => 129,  422 => 128,  418 => 126,  414 => 124,  403 => 122,  398 => 121,  393 => 120,  391 => 119,  388 => 118,  386 => 117,  382 => 116,  378 => 115,  372 => 111,  370 => 110,  367 => 109,  360 => 108,  353 => 107,  350 => 106,  341 => 102,  337 => 101,  331 => 100,  325 => 99,  322 => 98,  319 => 97,  316 => 96,  311 => 95,  307 => 94,  302 => 93,  298 => 92,  294 => 90,  291 => 89,  289 => 85,  285 => 77,  282 => 76,  278 => 75,  267 => 71,  256 => 67,  247 => 63,  243 => 61,  234 => 59,  228 => 58,  223 => 57,  219 => 56,  216 => 55,  214 => 54,  207 => 52,  204 => 51,  199 => 43,  195 => 41,  190 => 39,  186 => 38,  181 => 37,  179 => 36,  174 => 34,  167 => 30,  161 => 26,  155 => 24,  153 => 23,  148 => 20,  144 => 18,  141 => 17,  137 => 14,  134 => 13,  131 => 12,  128 => 11,  125 => 10,  122 => 9,  119 => 8,  108 => 7,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}{{ criteria.q ? \x27Search: \x27 ~ criteria.q : \x27Browse movies\x27 }}{% endblock %}

{% block body %}
    {% set genre_counts = {} %}
    {% for g in facets.genres %}{% set genre_counts = genre_counts|merge({(g.slug): g.count}) %}{% endfor %}
    {% set query = app.request.query.all %}
    {% set rt = criteria.runtimeBounds %}
    {% set rt_step = constant(\x27App\\\\Search\\\\MovieSearchCriteria::RUNTIME_STEP\x27) %}
    {% set rt_top = constant(\x27App\\\\Search\\\\MovieSearchCriteria::RUNTIME_SLIDER_MAX\x27) %}
    {% set rt_min = rt ? rt[0] : 0 %}
    {% set rt_max = rt ? (rt[1] ?? rt_top) : 0 %}

    <div class=\"row g-4\">
        {# ---------------- filter panel ---------------- #}
        <aside class=\"col-lg-3\" aria-labelledby=\"filters-heading\">
            {{ form_start(form, {attr: {class: \x27facets\x27, \x27data-controller\x27: \x27autosubmit\x27, id: \x27search-form\x27}}) }}
                {# Header stays visible while the panel scrolls, so Apply is always one click away. #}
                <div class=\"facets__head\">
                    <h2 id=\"filters-heading\" class=\"h6 mb-0\">Filters</h2>
                    <div class=\"d-flex gap-2\">
                        {% if criteria.hasFilters %}
                            <a href=\"{{ path(\x27app_movie_index\x27) }}\" class=\"btn btn-sm btn-quiet\">Clear all</a>
                        {% endif %}
                        <button type=\"submit\" class=\"btn btn-sm btn-warning\">Apply filters</button>
                    </div>
                </div>

                {{ form_row(form.q) }}

                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Average rating</legend>
                    <div class=\"facet-stars\" data-action=\"change->autosubmit#submit\">{{ form_widget(form.rating) }}</div>
                    <p class=\"small mb-0 facet-note\" id=\"rating-status\">
                        {% if criteria.rating %}
                            <strong>{{ criteria.rating == 5 ? \x275 stars only\x27 : criteria.rating ~ \x27 stars and up\x27 }}</strong>
                            &middot; {{ facets.ratings[criteria.rating] ?? 0 }} films
                            &middot; <a href=\"{{ path(\x27app_movie_index\x27, query|filter((v, k) => k != \x27rating\x27 and k != \x27page\x27)) }}\">clear</a>
                        {% else %}
                            Any rating. Click a star to filter.
                        {% endif %}
                    </p>
                </fieldset>

                {#
                    Running time: two range inputs on one track. They start together at 0 (= no filter) with the
                    RIGHT handle on top, so the first drag sets the longest running time; the left handle then sets
                    the shortest. range_slider_controller.js shades the chosen band; without JS both inputs still work.
                #}
                <fieldset class=\"facet\" data-controller=\"range-slider\"
                          data-range-slider-max-value=\"{{ rt_top }}\" data-range-slider-step-value=\"{{ rt_step }}\">
                    <legend class=\"facet__title\">Running time</legend>
                    {% set max_band = max(facets.runtimes|merge([1])) %}
                    <div class=\"rt-histogram\" aria-hidden=\"true\">
                        {% for start, n in facets.runtimes %}
                            <span class=\"rt-histogram__bar {{ rt and start + rt_step > rt_min and start < rt_max ? \x27is-in\x27 }}\"
                                  data-range-slider-target=\"bar\" data-start=\"{{ start }}\" style=\"height: {{ max(8, (n / max_band * 100)|round) }}%\"
                                  title=\"{{ n }} films\"></span>
                        {% endfor %}
                    </div>
                    <div class=\"dual-range\" data-range-slider-target=\"track\"
                         style=\"--lo: {{ (rt_min / rt_top * 100)|round(2) }}%; --hi: {{ (rt_max / rt_top * 100)|round(2) }}%\">
                        <div class=\"dual-range__track\"><div class=\"dual-range__fill\"></div></div>
                        <label class=\"visually-hidden\" for=\"rtmin\">Shortest running time</label>
                        <input type=\"range\" id=\"rtmin\" name=\"rtmin\" class=\"dual-range__input dual-range__input--min\"
                               min=\"0\" max=\"{{ rt_top }}\" step=\"{{ rt_step }}\" value=\"{{ rt_min }}\"
                               data-range-slider-target=\"min\" data-action=\"input->range-slider#update change->autosubmit#submit\">
                        <label class=\"visually-hidden\" for=\"rtmax\">Longest running time</label>
                        <input type=\"range\" id=\"rtmax\" name=\"rtmax\" class=\"dual-range__input dual-range__input--max\"
                               min=\"0\" max=\"{{ rt_top }}\" step=\"{{ rt_step }}\" value=\"{{ rt_max }}\"
                               data-range-slider-target=\"max\" data-action=\"input->range-slider#update change->autosubmit#submit\">
                    </div>
                    <div class=\"dual-range__scale\" aria-hidden=\"true\"><span>0</span><span>1h</span><span>2h</span><span>3h</span><span>4h+</span></div>
                    <output class=\"small facet-note d-block\" for=\"rtmin rtmax\" data-range-slider-target=\"output\">{{ criteria.runtimeLabel ?? \x27Any length. Drag the right handle first.\x27 }}</output>
                    {% do form.rtmin.setRendered() %}{% do form.rtmax.setRendered() %}
                </fieldset>

                {#
                    Genres are compact inline toggle pills, drawn as [Genre|count]. Each pill is still a real
                    checkbox (visually hidden, keyboard focusable) followed by its <label>, so the form submits
                    exactly as before and works without JavaScript or CSS. Selected pills also show a tick, so
                    the state never depends on colour alone.
                #}
                {#
                    Genres drill down: tick one and only the genres that also occur in those films stay on offer,
                    each counting the films that carry both (e.g. Drama, then War|2). Selected pills come first.
                #}
                {% set any_genre = criteria.genres|length > 0 %}
                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Genre</legend>
                    {% if any_genre %}<p class=\"small facet-note mt-0 mb-2\" id=\"genre-help\">Showing genres that also appear in these films. Tick another to narrow down.</p>{% endif %}
                    <div class=\"gpills\" {{ any_genre ? \x27aria-describedby=\"genre-help\"\x27 }}>
                        {% for pass in [\x27selected\x27, \x27others\x27] %}
                            {% for child in form.genres %}
                                {% set count = genre_counts[child.vars.value] ?? 0 %}
                                {% if (pass == \x27selected\x27) == child.vars.checked and (child.vars.checked or count > 0) %}
                                    <div class=\"gpill\">
                                        <input type=\"checkbox\" class=\"gpill__input\" id=\"{{ child.vars.id }}\" name=\"{{ child.vars.full_name }}\"
                                               value=\"{{ child.vars.value }}\" {{ child.vars.checked ? \x27checked\x27 }} data-action=\"autosubmit#submit\">
                                        <label class=\"gpill__label\" for=\"{{ child.vars.id }}\">
                                            <span class=\"gpill__name\">{{ child.vars.label }}</span><span class=\"gpill__count\">{{ count }}<span class=\"visually-hidden\"> films</span></span>
                                        </label>
                                    </div>
                                {% endif %}
                                {% do child.setRendered() %}
                            {% endfor %}
                        {% endfor %}
                    </div>
                    {% do form.genres.setRendered() %}
                </fieldset>

                <fieldset class=\"facet\">
                    <legend class=\"facet__title\">Decade</legend>
                    <label class=\"visually-hidden\" for=\"{{ form.decade.vars.id }}\">Decade</label>
                    {{ form_widget(form.decade, {attr: {\x27data-action\x27: \x27autosubmit#submit\x27}}) }}
                    {% if facets.decades %}
                        <div class=\"decade-bars mt-2\" aria-hidden=\"true\">
                            {% set max_decade = max(facets.decades) %}
                            {% for decade, n in facets.decades %}
                                <div class=\"decade-bars__row\"><span>{{ decade }}s</span>
                                    <span class=\"decade-bars__bar\" style=\"width: {{ (n / max_decade * 100)|round }}%\"></span><span>{{ n }}</span></div>
                            {% endfor %}
                        </div>
                    {% endif %}
                </fieldset>

                {{ form_row(form.sort, {attr: {\x27data-action\x27: \x27autosubmit#submit\x27}}) }}
            {{ form_end(form) }}
        </aside>

        {# ---------------- results ---------------- #}
        <section class=\"col-lg-9\" aria-labelledby=\"results-heading\">
            <div class=\"results-bar mb-3\">
                <div>
                    <h1 id=\"results-heading\" class=\"h3 mb-0\">
                        {% if criteria.q %}Results for \"{{ criteria.q }}\"{% else %}Browse movies{% endif %}
                    </h1>
                    <span class=\"text-body-secondary small\" role=\"status\">{{ movies.totalItemCount }} {{ movies.totalItemCount == 1 ? \x27film\x27 : \x27films\x27 }} found</span>
                </div>
                <nav aria-label=\"Results pages\">{{ knp_pagination_render(movies) }}</nav>
            </div>

            {% if criteria.hasFilters %}
                <ul class=\"active-filters list-unstyled mb-3 d-flex flex-wrap gap-2\" aria-label=\"Active filters\">
                    {% if criteria.q %}<li class=\"chip\">\"{{ criteria.q }}\"</li>{% endif %}
                    {% for genre in criteria.genres %}<li class=\"chip\">{{ genre.name }}</li>{% endfor %}
                    {% if criteria.rating %}<li class=\"chip\">{{ criteria.rating }}★{{ criteria.rating < 5 ? \x27 and up\x27 }}</li>{% endif %}
                    {% if criteria.runtimeLabel %}<li class=\"chip\">{{ criteria.runtimeLabel }}</li>{% endif %}
                    {% if criteria.decade %}<li class=\"chip\">{{ criteria.decade }}s</li>{% endif %}
                </ul>
            {% endif %}

            <div class=\"row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3\">
                {# First tile on every page: a blank \"Add a movie\" card (visitors are asked to log in first).
                   With 11 films per page that makes exactly three rows of four. #}
                <div class=\"col\">{{ include(\x27_partials/_add_movie_card.html.twig\x27, {title: criteria.q}) }}</div>
                {% for movie in movies %}
                    <div class=\"col\">{{ include(\x27_partials/_movie_card.html.twig\x27) }}</div>
                {% endfor %}
            </div>

            {% if movies.totalItemCount == 0 %}
                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5 mb-2\">No films match those filters.</p>
                    {% if criteria.q and is_granted(\x27ROLE_USER\x27) %}
                        <p class=\"mb-3\">Is \"{{ criteria.q }}\" missing from {{ site_name }}?</p>
                        <a href=\"{{ path(\x27app_movie_new\x27, {title: criteria.q}) }}\" class=\"btn btn-warning\">Add \"{{ criteria.q }}\"</a>
                    {% elseif criteria.q %}
                        <p><a href=\"{{ path(\x27app_login\x27) }}\">Log in</a> to add a missing film.</p>
                    {% endif %}
                </div>
            {% endif %}

        </section>
    </div>
{% endblock %}
", "movie/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\movie\\index.html.twig");
    }
}
