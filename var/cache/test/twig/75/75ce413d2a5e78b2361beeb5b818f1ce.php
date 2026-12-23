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

/* _partials/_poster.html.twig */
class __TwigTemplate_952829eac31aaa79ad144ac0737c8d5a extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_poster.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_poster.html.twig"));

        // line 2
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 2, $this->source); })()), "posterFilename", [], "any", false, false, false, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 3
            yield "    <img src=\"";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })()), "posterFilename", [], "any", false, false, false, 3)), "html", null, true);
            yield "\" alt=\"Poster for ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })()), "title", [], "any", false, false, false, 3), "html", null, true);
            yield "\" class=\"poster\"
         loading=\"";
            // line 4
            yield (string) (((($tmp = ((array_key_exists("eager", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["eager"]) || array_key_exists("eager", $context) ? $context["eager"] : (function () { throw new RuntimeError('Variable "eager" does not exist.', 4, $this->source); })()), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("eager") : ("lazy"));
            yield "\">
";
        } else {
            // line 6
            yield "    <div class=\"poster poster--placeholder\" style=\"--hue: ";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->hue(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6)), "html", null, true);
            yield "\" role=\"img\" aria-label=\"No poster for ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6), "html", null, true);
            yield "\">
        <span class=\"poster__title\">";
            // line 7
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 7, $this->source); })()), "title", [], "any", false, false, false, 7), "html", null, true);
            yield "</span>
        <span class=\"poster__year\">";
            // line 8
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 8, $this->source); })()), "releaseYear", [], "any", false, false, false, 8), "html", null, true);
            yield "</span>
    </div>
";
        }
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_partials/_poster.html.twig";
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
        return array (  78 => 8,  74 => 7,  67 => 6,  62 => 4,  55 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Movie poster, or a generated typographic placeholder when no cover art was uploaded. Params: movie, eager (bool) #}
{% if movie.posterFilename %}
    <img src=\"{{ upload_url(movie.posterFilename) }}\" alt=\"Poster for {{ movie.title }}\" class=\"poster\"
         loading=\"{{ eager|default(false) ? \x27eager\x27 : \x27lazy\x27 }}\">
{% else %}
    <div class=\"poster poster--placeholder\" style=\"--hue: {{ movie.title|hue }}\" role=\"img\" aria-label=\"No poster for {{ movie.title }}\">
        <span class=\"poster__title\">{{ movie.title }}</span>
        <span class=\"poster__year\">{{ movie.releaseYear }}</span>
    </div>
{% endif %}
", "_partials/_poster.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_poster.html.twig");
    }
}
