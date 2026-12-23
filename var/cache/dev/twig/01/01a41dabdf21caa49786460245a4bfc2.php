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

/* director/_director_card.html.twig */
class __TwigTemplate_25b5a4d00d0b1a7fb518f07347adca66 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/_director_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/_director_card.html.twig"));

        // line 2
        $context["director"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 2, $this->source); })()), "person", [], "any", false, false, false, 2);
        // line 3
        yield "<article class=\"director-card\">
    ";
        // line 4
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => ["displayName" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 4, $this->source); })()), "name", [], "any", false, false, false, 4), "avatarFilename" => null], "size" => 52]);
        yield "
    <div class=\"flex-grow-1 min-w-0\">
        <h3 class=\"h6 mb-1\">
            <a href=\"";
        // line 7
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 7, $this->source); })()), "slug", [], "any", false, false, false, 7)]), "html", null, true);
        yield "\" class=\"director-card__name stretched-link\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 7, $this->source); })()), "name", [], "any", false, false, false, 7), "html", null, true);
        yield "</a>
        </h3>
        <div class=\"small text-body-secondary\">
            ";
        // line 10
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 10, $this->source); })()), "films", [], "any", false, false, false, 10), "html", null, true);
        yield " ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 10, $this->source); })()), "films", [], "any", false, false, false, 10) == 1)) ? ("film") : ("films"));
        yield "
            ";
        // line 11
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 11, $this->source); })()), "filmAverage", [], "any", false, false, false, 11))) {
            yield "&middot; films avg ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 11, $this->source); })()), "filmAverage", [], "any", false, false, false, 11), 1), "html", null, true);
            yield "★";
        }
        // line 12
        yield "        </div>
        <div class=\"d-flex align-items-center gap-1 small mt-1\">
            ";
        // line 14
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 14, $this->source); })()), "reviewCount", [], "any", false, false, false, 14) > 0)) {
            // line 15
            yield "                ";
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 15, $this->source); })()), "reviewAverage", [], "any", false, false, false, 15), ["size" => "sm"]);
            yield "
                <span class=\"text-body-secondary\">";
            // line 16
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 16, $this->source); })()), "reviewAverage", [], "any", false, false, false, 16), 1), "html", null, true);
            yield " &middot; ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 16, $this->source); })()), "reviewCount", [], "any", false, false, false, 16), "html", null, true);
            yield " ";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["row"]) || array_key_exists("row", $context) ? $context["row"] : (function () { throw new RuntimeError('Variable "row" does not exist.', 16, $this->source); })()), "reviewCount", [], "any", false, false, false, 16) == 1)) ? ("director review") : ("director reviews"));
            yield "</span>
            ";
        } else {
            // line 18
            yield "                <span class=\"text-body-secondary\">No director reviews yet</span>
            ";
        }
        // line 20
        yield "        </div>
    </div>
    <div class=\"director-strip d-none d-sm-flex\" aria-hidden=\"true\">
        ";
        // line 23
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["director"]) || array_key_exists("director", $context) ? $context["director"] : (function () { throw new RuntimeError('Variable "director" does not exist.', 23, $this->source); })()), "directedMovies", [], "any", false, false, false, 23), 0, 3));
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
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => $context["movie"]]);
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
        // line 24
        yield "    </div>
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
        return "director/_director_card.html.twig";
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
        return array (  144 => 24,  113 => 23,  108 => 20,  104 => 18,  95 => 16,  90 => 15,  88 => 14,  84 => 12,  78 => 11,  72 => 10,  64 => 7,  58 => 4,  55 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# One director in a grid. Params: row (from DirectorStatistics::directory()) #}
{% set director = row.person %}
<article class=\"director-card\">
    {{ include(\x27_partials/_avatar.html.twig\x27, {user: {displayName: director.name, avatarFilename: null}, size: 52}) }}
    <div class=\"flex-grow-1 min-w-0\">
        <h3 class=\"h6 mb-1\">
            <a href=\"{{ path(\x27app_director_show\x27, {slug: director.slug}) }}\" class=\"director-card__name stretched-link\">{{ director.name }}</a>
        </h3>
        <div class=\"small text-body-secondary\">
            {{ row.films }} {{ row.films == 1 ? \x27film\x27 : \x27films\x27 }}
            {% if row.filmAverage is not null %}&middot; films avg {{ row.filmAverage|number_format(1) }}★{% endif %}
        </div>
        <div class=\"d-flex align-items-center gap-1 small mt-1\">
            {% if row.reviewCount > 0 %}
                {{ awd_rating_stars(row.reviewAverage, {size: \x27sm\x27}) }}
                <span class=\"text-body-secondary\">{{ row.reviewAverage|number_format(1) }} &middot; {{ row.reviewCount }} {{ row.reviewCount == 1 ? \x27director review\x27 : \x27director reviews\x27 }}</span>
            {% else %}
                <span class=\"text-body-secondary\">No director reviews yet</span>
            {% endif %}
        </div>
    </div>
    <div class=\"director-strip d-none d-sm-flex\" aria-hidden=\"true\">
        {% for movie in director.directedMovies|slice(0, 3) %}{{ include(\x27_partials/_poster.html.twig\x27, {movie: movie}) }}{% endfor %}
    </div>
</article>
", "director/_director_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\director\\_director_card.html.twig");
    }
}
