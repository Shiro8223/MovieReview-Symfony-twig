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

/* seo/sitemap.xml.twig */
class __TwigTemplate_0f6d3c7ae12d1519bbfa53f1948c26c9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "seo/sitemap.xml.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "seo/sitemap.xml.twig"));

        // line 1
        yield "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">
";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["app_home", "app_movie_index", "app_director_index", "app_review_index", "app_terms"]);
        foreach ($context['_seq'] as $context["_key"] => $context["route"]) {
            // line 4
            yield "    <url><loc>";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl($context["route"]);
            yield "</loc></url>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['route'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 6
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["movies"]) || array_key_exists("movies", $context) ? $context["movies"] : (function () { throw new RuntimeError('Variable "movies" does not exist.', 6, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["movie"]) {
            // line 7
            yield "    <url><loc>";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "slug", [], "any", false, false, false, 7)]), "html", null, true);
            yield "</loc><lastmod>";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate((((CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "updatedAt", [], "any", true, true, false, 7) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "updatedAt", [], "any", false, false, false, 7)))) ? (CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "updatedAt", [], "any", false, false, false, 7)) : (CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "createdAt", [], "any", false, false, false, 7))), "Y-m-d"), "html", null, true);
            yield "</lastmod></url>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['movie'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 9
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["directors"]) || array_key_exists("directors", $context) ? $context["directors"] : (function () { throw new RuntimeError('Variable "directors" does not exist.', 9, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["director"]) {
            // line 10
            yield "    <url><loc>";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["director"], "slug", [], "any", false, false, false, 10)]), "html", null, true);
            yield "</loc></url>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['director'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 12
        yield "</urlset>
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
        return "seo/sitemap.xml.twig";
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
        return array (  101 => 12,  91 => 10,  87 => 9,  75 => 7,  71 => 6,  61 => 4,  57 => 3,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">
{% for route in [\x27app_home\x27, \x27app_movie_index\x27, \x27app_director_index\x27, \x27app_review_index\x27, \x27app_terms\x27] %}
    <url><loc>{{ url(route) }}</loc></url>
{% endfor %}
{% for movie in movies %}
    <url><loc>{{ url(\x27app_movie_show\x27, {slug: movie.slug}) }}</loc><lastmod>{{ (movie.updatedAt ?? movie.createdAt)|date(\x27Y-m-d\x27) }}</lastmod></url>
{% endfor %}
{% for director in directors %}
    <url><loc>{{ url(\x27app_director_show\x27, {slug: director.slug}) }}</loc></url>
{% endfor %}
</urlset>
", "seo/sitemap.xml.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\seo\\sitemap.xml.twig");
    }
}
