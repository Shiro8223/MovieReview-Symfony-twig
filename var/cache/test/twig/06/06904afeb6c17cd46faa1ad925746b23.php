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

/* review/_form.html.twig */
class __TwigTemplate_5c340ea3da92128fe4c62e3ba44c29cc extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/_form.html.twig"));

        // line 2
        yield "<div class=\"row g-4\">
    <div class=\"col-md-3 d-none d-md-block\">";
        // line 3
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 3, $this->source); })())]);
        yield "</div>
    <div class=\"col-md-9\">
        ";
        // line 5
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 5, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
            ";
        // line 6
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 6, $this->source); })()), "rating", [], "any", false, false, false, 6), 'row');
        yield "
            ";
        // line 7
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 7, $this->source); })()), "headline", [], "any", false, false, false, 7), 'row');
        yield "
            ";
        // line 8
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), "body", [], "any", false, false, false, 8), 'row');
        yield "
            ";
        // line 9
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 9, $this->source); })()), "containsSpoilers", [], "any", false, false, false, 9), 'row');
        yield "
            <div class=\"d-flex gap-2 mt-3\">
                <button type=\"submit\" class=\"btn btn-warning px-4\">";
        // line 11
        yield (string) $this->escaper->escape((isset($context["button_label"]) || array_key_exists("button_label", $context) ? $context["button_label"] : (function () { throw new RuntimeError('Variable "button_label" does not exist.', 11, $this->source); })()), "html", null, true);
        yield "</button>
                <a href=\"";
        // line 12
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 12, $this->source); })()), "slug", [], "any", false, false, false, 12)]), "html", null, true);
        yield "\" class=\"btn btn-outline-secondary\">Cancel</a>
            </div>
        ";
        // line 14
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), 'form_end');
        yield "
    </div>
</div>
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
        return "review/_form.html.twig";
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
        return array (  91 => 14,  86 => 12,  82 => 11,  77 => 9,  73 => 8,  69 => 7,  65 => 6,  61 => 5,  56 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Params: form, movie, button_label #}
<div class=\"row g-4\">
    <div class=\"col-md-3 d-none d-md-block\">{{ include(\x27_partials/_poster.html.twig\x27, {movie: movie}) }}</div>
    <div class=\"col-md-9\">
        {{ form_start(form, {attr: {novalidate: \x27novalidate\x27}}) }}
            {{ form_row(form.rating) }}
            {{ form_row(form.headline) }}
            {{ form_row(form.body) }}
            {{ form_row(form.containsSpoilers) }}
            <div class=\"d-flex gap-2 mt-3\">
                <button type=\"submit\" class=\"btn btn-warning px-4\">{{ button_label }}</button>
                <a href=\"{{ path(\x27app_movie_show\x27, {slug: movie.slug}) }}\" class=\"btn btn-outline-secondary\">Cancel</a>
            </div>
        {{ form_end(form) }}
    </div>
</div>
", "review/_form.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\review\\_form.html.twig");
    }
}
