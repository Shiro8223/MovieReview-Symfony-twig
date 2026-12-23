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

/* _partials/_movie_card.html.twig */
class __TwigTemplate_6518275cac88a1df2e63aabfe443b7d6 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_movie_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_movie_card.html.twig"));

        // line 2
        yield "<article class=\"movie-card h-100\">
    <a href=\"";
        // line 3
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })()), "slug", [], "any", false, false, false, 3)]), "html", null, true);
        yield "\" class=\"movie-card__link stretched-link\" aria-label=\"";
        yield (string) $this->escaper->escape((isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })()), "html", null, true);
        yield "\">
        ";
        // line 4
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 4, $this->source); })())]);
        yield "
    </a>
    <div class=\"movie-card__body\">
        <h3 class=\"movie-card__title h6 mb-1\">";
        // line 7
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 7, $this->source); })()), "title", [], "any", false, false, false, 7), "html", null, true);
        yield "</h3>
        <div class=\"text-body-secondary small mb-1\">";
        // line 8
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "releaseYear", [], "any", false, false, false, 8), "html", null, true);
        yield " &middot; ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "runningTimeLabel", [], "any", false, false, false, 8), "html", null, true);
        yield " &middot; ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "director", [], "any", false, false, false, 8), "name", [], "any", false, false, false, 8), "html", null, true);
        yield "</div>
        ";
        // line 9
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 9, $this->source); })()), "reviewCount", [], "any", false, false, false, 9) > 0)) {
            // line 10
            yield "            <div class=\"d-flex align-items-center gap-1\">
                ";
            // line 11
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 11, $this->source); })()), "averageRating", [], "any", false, false, false, 11), ["size" => "sm", "show_value" => true]);
            yield "
                <span class=\"small text-body-secondary\">(";
            // line 12
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 12, $this->source); })()), "reviewCount", [], "any", false, false, false, 12), "html", null, true);
            yield ")</span>
            </div>
        ";
        } else {
            // line 15
            yield "            <div class=\"small text-body-secondary\">No reviews yet</div>
        ";
        }
        // line 17
        yield "        <div class=\"mt-2 d-flex flex-wrap gap-1\">
            ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 18, $this->source); })()), "genres", [], "any", false, false, false, 18));
        foreach ($context['_seq'] as $context["_key"] => $context["genre"]) {
            yield "<span class=\"badge rounded-pill genre-pill\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["genre"], "name", [], "any", false, false, false, 18), "html", null, true);
            yield "</span>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['genre'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 19
        yield "        </div>
    </div>
</article>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_partials/_movie_card.html.twig";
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
        return array (  114 => 19,  102 => 18,  99 => 17,  95 => 15,  89 => 12,  85 => 11,  82 => 10,  80 => 9,  72 => 8,  68 => 7,  62 => 4,  56 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# One movie in a grid. Params: movie #}
<article class=\"movie-card h-100\">
    <a href=\"{{ path(\x27app_movie_show\x27, {slug: movie.slug}) }}\" class=\"movie-card__link stretched-link\" aria-label=\"{{ movie }}\">
        {{ include(\x27_partials/_poster.html.twig\x27, {movie: movie}) }}
    </a>
    <div class=\"movie-card__body\">
        <h3 class=\"movie-card__title h6 mb-1\">{{ movie.title }}</h3>
        <div class=\"text-body-secondary small mb-1\">{{ movie.releaseYear }} &middot; {{ movie.runningTimeLabel }} &middot; {{ movie.director.name }}</div>
        {% if movie.reviewCount > 0 %}
            <div class=\"d-flex align-items-center gap-1\">
                {{ awd_rating_stars(movie.averageRating, {size: \x27sm\x27, show_value: true}) }}
                <span class=\"small text-body-secondary\">({{ movie.reviewCount }})</span>
            </div>
        {% else %}
            <div class=\"small text-body-secondary\">No reviews yet</div>
        {% endif %}
        <div class=\"mt-2 d-flex flex-wrap gap-1\">
            {% for genre in movie.genres %}<span class=\"badge rounded-pill genre-pill\">{{ genre.name }}</span>{% endfor %}
        </div>
    </div>
</article>
", "_partials/_movie_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_movie_card.html.twig");
    }
}
