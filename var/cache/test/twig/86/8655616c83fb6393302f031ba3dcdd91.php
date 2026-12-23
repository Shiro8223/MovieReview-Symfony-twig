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

/* review/index.html.twig */
class __TwigTemplate_3271eb0cdd00f138fb3d086dc4fc33a4 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/index.html.twig"));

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

        yield "Latest reviews";
        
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
        yield "    <div class=\"results-bar mb-3\">
        <div>
            <h1 class=\"h3 mb-0\">Latest reviews</h1>
            <span class=\"text-body-secondary small\" role=\"status\">";
        // line 9
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 9, $this->source); })()), "totalItemCount", [], "any", false, false, false, 9), "html", null, true);
        yield " ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 9, $this->source); })()), "totalItemCount", [], "any", false, false, false, 9) == 1)) ? ("review") : ("reviews"));
        yield (string) (((($tmp = (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 9, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape((((" rated " . (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 9, $this->source); })())) . "★") . ((((isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 9, $this->source); })()) < 5)) ? (" or more") : (""))), "html", null, true)) : (""));
        yield "</span>
        </div>
        <nav aria-label=\"Review pages\">";
        // line 11
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 11, $this->source); })()));
        yield "</nav>
    </div>

    <div class=\"row g-4\">
        ";
        // line 16
        yield "        <aside class=\"col-lg-3\" aria-labelledby=\"feed-filters-heading\">
            <div class=\"facets\">
                <div class=\"facets__head\"><h2 id=\"feed-filters-heading\" class=\"h6 mb-0\">Filter reviews</h2></div>
                <div class=\"facet\">
                    <p class=\"facet__title mb-1\" id=\"star-filter-label\">Minimum rating</p>
                    <div class=\"star-filter\" role=\"group\" aria-labelledby=\"star-filter-label\">
                        ";
        // line 22
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(range(1, 5));
        foreach ($context['_seq'] as $context["_key"] => $context["n"]) {
            // line 23
            yield "                            <a class=\"star-filter__star ";
            yield (string) ((((($tmp = (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 23, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp) && ($context["n"] <= (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 23, $this->source); })())))) ? ("is-on") : (""));
            yield "\" href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_index", ["min" => $context["n"], "sort" => (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 23, $this->source); })())]), "html", null, true);
            yield "\"
                               aria-label=\"";
            // line 24
            yield (string) ((($context["n"] == 5)) ? ("5 stars only") : ($this->escaper->escape(($context["n"] . " stars and up"), "html", null, true)));
            yield "\" ";
            yield (string) ((((isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 24, $this->source); })()) == $context["n"])) ? ("aria-current=\"true\"") : (""));
            yield ">★</a>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['n'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 26
        yield "                    </div>
                    <p class=\"small facet-note mb-0\">
                        ";
        // line 28
        if ((($tmp = (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 28, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield (string) ((((isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 28, $this->source); })()) == 5)) ? ("5 stars only") : ($this->escaper->escape(((isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 28, $this->source); })()) . " stars and up"), "html", null, true)));
            yield " &middot; <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_index", ["sort" => (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 28, $this->source); })())]), "html", null, true);
            yield "\">clear</a>
                        ";
        } else {
            // line 29
            yield "Any rating. Click a star to filter.";
        }
        // line 30
        yield "                    </p>
                </div>
                <form method=\"get\" class=\"facet mb-0\" data-controller=\"autosubmit\">
                    ";
        // line 33
        if ((($tmp = (isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 33, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<input type=\"hidden\" name=\"min\" value=\"";
            yield (string) $this->escaper->escape((isset($context["min_rating"]) || array_key_exists("min_rating", $context) ? $context["min_rating"] : (function () { throw new RuntimeError('Variable "min_rating" does not exist.', 33, $this->source); })()), "html", null, true);
            yield "\">";
        }
        // line 34
        yield "                    <label for=\"feed-sort\" class=\"facet__title d-block\">Sort by</label>
                    <select id=\"feed-sort\" name=\"sort\" class=\"form-select\" data-action=\"autosubmit#submit\">
                        ";
        // line 36
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::constant("App\\Repository\\ReviewRepository::FEED_SORTS"));
        foreach ($context['_seq'] as $context["label"] => $context["value"]) {
            // line 37
            yield "                            <option value=\"";
            yield (string) $this->escaper->escape($context["value"], "html", null, true);
            yield "\" ";
            yield (string) ((($context["value"] == (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 37, $this->source); })()))) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['value'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 39
        yield "                    </select>
                    <noscript><button class=\"btn btn-sm btn-quiet mt-2\">Apply</button></noscript>
                </form>
            </div>
        </aside>

        ";
        // line 46
        yield "        <section class=\"col-lg-9\" aria-label=\"Reviews\">
            ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 47, $this->source); })()));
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
            // line 48
            yield "                <div class=\"feed-item\">
                    <a class=\"feed-item__poster\" href=\"";
            // line 49
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "movie", [], "any", false, false, false, 49), "slug", [], "any", false, false, false, 49)]), "html", null, true);
            yield "\" tabindex=\"-1\" aria-hidden=\"true\">
                        ";
            // line 50
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => CoreExtension::getAttribute($this->env, $this->source, $context["review"], "movie", [], "any", false, false, false, 50)]);
            yield "
                    </a>
                    ";
            // line 52
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_review_card.html.twig", ["review" => $context["review"], "show_movie" => true]);
            yield "
                </div>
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
        // line 54
        if (!$context['_iterated']) {
            // line 55
            yield "                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5 mb-2\">No reviews match.</p>
                    <a href=\"";
            // line 57
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_index");
            yield "\">Show all reviews</a>
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['review'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 60
        yield "        </section>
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
        return "review/index.html.twig";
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
        return array (  275 => 60,  265 => 57,  261 => 55,  259 => 54,  244 => 52,  239 => 50,  235 => 49,  232 => 48,  214 => 47,  211 => 46,  203 => 39,  189 => 37,  185 => 36,  181 => 34,  175 => 33,  170 => 30,  167 => 29,  159 => 28,  155 => 26,  144 => 24,  137 => 23,  133 => 22,  125 => 16,  118 => 11,  110 => 9,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Latest reviews{% endblock %}

{% block body %}
    <div class=\"results-bar mb-3\">
        <div>
            <h1 class=\"h3 mb-0\">Latest reviews</h1>
            <span class=\"text-body-secondary small\" role=\"status\">{{ reviews.totalItemCount }} {{ reviews.totalItemCount == 1 ? \x27review\x27 : \x27reviews\x27 }}{{ min_rating ? \x27 rated \x27 ~ min_rating ~ \x27★\x27 ~ (min_rating < 5 ? \x27 or more\x27) }}</span>
        </div>
        <nav aria-label=\"Review pages\">{{ knp_pagination_render(reviews) }}</nav>
    </div>

    <div class=\"row g-4\">
        {# ---------------- filters: same star control and red theme as Browse ---------------- #}
        <aside class=\"col-lg-3\" aria-labelledby=\"feed-filters-heading\">
            <div class=\"facets\">
                <div class=\"facets__head\"><h2 id=\"feed-filters-heading\" class=\"h6 mb-0\">Filter reviews</h2></div>
                <div class=\"facet\">
                    <p class=\"facet__title mb-1\" id=\"star-filter-label\">Minimum rating</p>
                    <div class=\"star-filter\" role=\"group\" aria-labelledby=\"star-filter-label\">
                        {% for n in 1..5 %}
                            <a class=\"star-filter__star {{ min_rating and n <= min_rating ? \x27is-on\x27 }}\" href=\"{{ path(\x27app_review_index\x27, {min: n, sort: sort}) }}\"
                               aria-label=\"{{ n == 5 ? \x275 stars only\x27 : n ~ \x27 stars and up\x27 }}\" {{ min_rating == n ? \x27aria-current=\"true\"\x27 }}>★</a>
                        {% endfor %}
                    </div>
                    <p class=\"small facet-note mb-0\">
                        {% if min_rating %}{{ min_rating == 5 ? \x275 stars only\x27 : min_rating ~ \x27 stars and up\x27 }} &middot; <a href=\"{{ path(\x27app_review_index\x27, {sort: sort}) }}\">clear</a>
                        {% else %}Any rating. Click a star to filter.{% endif %}
                    </p>
                </div>
                <form method=\"get\" class=\"facet mb-0\" data-controller=\"autosubmit\">
                    {% if min_rating %}<input type=\"hidden\" name=\"min\" value=\"{{ min_rating }}\">{% endif %}
                    <label for=\"feed-sort\" class=\"facet__title d-block\">Sort by</label>
                    <select id=\"feed-sort\" name=\"sort\" class=\"form-select\" data-action=\"autosubmit#submit\">
                        {% for label, value in constant(\x27App\\\\Repository\\\\ReviewRepository::FEED_SORTS\x27) %}
                            <option value=\"{{ value }}\" {{ value == sort ? \x27selected\x27 }}>{{ label }}</option>
                        {% endfor %}
                    </select>
                    <noscript><button class=\"btn btn-sm btn-quiet mt-2\">Apply</button></noscript>
                </form>
            </div>
        </aside>

        {# ---------------- feed: each review beside its film\x27s poster ---------------- #}
        <section class=\"col-lg-9\" aria-label=\"Reviews\">
            {% for review in reviews %}
                <div class=\"feed-item\">
                    <a class=\"feed-item__poster\" href=\"{{ path(\x27app_movie_show\x27, {slug: review.movie.slug}) }}\" tabindex=\"-1\" aria-hidden=\"true\">
                        {{ include(\x27_partials/_poster.html.twig\x27, {movie: review.movie}) }}
                    </a>
                    {{ include(\x27_partials/_review_card.html.twig\x27, {review: review, show_movie: true}) }}
                </div>
            {% else %}
                <div class=\"empty-state text-center py-5\">
                    <p class=\"fs-5 mb-2\">No reviews match.</p>
                    <a href=\"{{ path(\x27app_review_index\x27) }}\">Show all reviews</a>
                </div>
            {% endfor %}
        </section>
    </div>
{% endblock %}
", "review/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\review\\index.html.twig");
    }
}
