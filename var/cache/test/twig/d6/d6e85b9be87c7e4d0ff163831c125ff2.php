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

/* review/_pick_card.html.twig */
class __TwigTemplate_cdbef0201a67f0802585a2ae3ccb8955 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/_pick_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/_pick_card.html.twig"));

        // line 2
        yield "<article class=\"pick-card\">
    ";
        // line 3
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })())]);
        yield "
    <div class=\"pick-card__body\">
        <h3 class=\"h6 mb-0 text-truncate\">
            <a class=\"stretched-link text-reset text-decoration-none\" href=\"";
        // line 6
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_new", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 6, $this->source); })()), "slug", [], "any", false, false, false, 6)]), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6), "html", null, true);
        yield "<span class=\"visually-hidden\">: write a review</span></a>
        </h3>
        <div class=\"small text-body-secondary\">";
        // line 8
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "releaseYear", [], "any", false, false, false, 8), "html", null, true);
        yield " &middot; ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "director", [], "any", false, false, false, 8), "name", [], "any", false, false, false, 8), "html", null, true);
        yield "</div>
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
        return "review/_pick_card.html.twig";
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
        return array (  69 => 8,  62 => 6,  56 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# One film in the \"Write a review\" picker; the whole card opens the review form. Params: movie #}
<article class=\"pick-card\">
    {{ include(\x27_partials/_poster.html.twig\x27, {movie: movie}) }}
    <div class=\"pick-card__body\">
        <h3 class=\"h6 mb-0 text-truncate\">
            <a class=\"stretched-link text-reset text-decoration-none\" href=\"{{ path(\x27app_review_new\x27, {slug: movie.slug}) }}\">{{ movie.title }}<span class=\"visually-hidden\">: write a review</span></a>
        </h3>
        <div class=\"small text-body-secondary\">{{ movie.releaseYear }} &middot; {{ movie.director.name }}</div>
    </div>
</article>
", "review/_pick_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\review\\_pick_card.html.twig");
    }
}
