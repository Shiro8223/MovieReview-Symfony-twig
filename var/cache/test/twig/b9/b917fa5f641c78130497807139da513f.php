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

/* movie/_form.html.twig */
class __TwigTemplate_92edae6502303b38ff200e1583ed1d3d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "movie/_form.html.twig"));

        // line 2
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 2, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate", "data-controller" => "image-preview"]]);
        yield "
    <div class=\"row g-4\">
        <div class=\"col-md-8\">
            <div class=\"row g-3\">
                <div class=\"col-md-8\">";
        // line 6
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6), 'row');
        yield "</div>
                <div class=\"col-md-4\">";
        // line 7
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 7, $this->source); })()), "releaseYear", [], "any", false, false, false, 7), 'row');
        yield "</div>
                <div class=\"col-md-8\">";
        // line 8
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), "director", [], "any", false, false, false, 8), 'row');
        yield "</div>
                <div class=\"col-md-4\">";
        // line 9
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 9, $this->source); })()), "runningTime", [], "any", false, false, false, 9), 'row');
        yield "</div>
            </div>
            ";
        // line 11
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 11, $this->source); })()), "cast", [], "any", false, false, false, 11), 'row');
        yield "
            <div class=\"genre-grid\">";
        // line 12
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), "genres", [], "any", false, false, false, 12), 'row');
        yield "</div>
            ";
        // line 13
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), "synopsis", [], "any", false, false, false, 13), 'row');
        yield "
        </div>
        <div class=\"col-md-4\">
            <div class=\"poster-preview mb-2\">
                <img data-image-preview-target=\"output\" alt=\"Poster preview\" class=\"poster ";
        // line 17
        yield (string) (((array_key_exists("movie", $context) && (($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 17, $this->source); })()), "posterFilename", [], "any", false, false, false, 17)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) ? ("") : ("d-none"));
        yield "\"
                     src=\"";
        // line 18
        yield (string) (((array_key_exists("movie", $context) && (($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 18, $this->source); })()), "posterFilename", [], "any", false, false, false, 18)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) ? ($this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 18, $this->source); })()), "posterFilename", [], "any", false, false, false, 18)), "html", null, true)) : (""));
        yield "\">
            </div>
            ";
        // line 20
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "posterFile", [], "any", false, false, false, 20), 'row');
        yield "
        </div>
    </div>
    ";
        // line 23
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_people_datalist.html.twig");
        yield "
    <div class=\"d-flex gap-2 mt-3\">
        <button type=\"submit\" class=\"btn btn-warning px-4\">";
        // line 25
        yield (string) $this->escaper->escape((isset($context["button_label"]) || array_key_exists("button_label", $context) ? $context["button_label"] : (function () { throw new RuntimeError('Variable "button_label" does not exist.', 25, $this->source); })()), "html", null, true);
        yield "</button>
        <a href=\"";
        // line 26
        yield (string) ((array_key_exists("movie", $context)) ? ($this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["movie"]) || array_key_exists("movie", $context) ? $context["movie"] : (function () { throw new RuntimeError('Variable "movie" does not exist.', 26, $this->source); })()), "slug", [], "any", false, false, false, 26)]), "html", null, true)) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index")));
        yield "\" class=\"btn btn-outline-secondary\">Cancel</a>
    </div>
";
        // line 28
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), 'form_end');
        yield "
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
        return "movie/_form.html.twig";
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
        return array (  121 => 28,  116 => 26,  112 => 25,  107 => 23,  101 => 20,  96 => 18,  92 => 17,  85 => 13,  81 => 12,  77 => 11,  72 => 9,  68 => 8,  64 => 7,  60 => 6,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Shared by new.html.twig and edit.html.twig. Params: form, people, movie (optional), button_label #}
{{ form_start(form, {attr: {novalidate: \x27novalidate\x27, \x27data-controller\x27: \x27image-preview\x27}}) }}
    <div class=\"row g-4\">
        <div class=\"col-md-8\">
            <div class=\"row g-3\">
                <div class=\"col-md-8\">{{ form_row(form.title) }}</div>
                <div class=\"col-md-4\">{{ form_row(form.releaseYear) }}</div>
                <div class=\"col-md-8\">{{ form_row(form.director) }}</div>
                <div class=\"col-md-4\">{{ form_row(form.runningTime) }}</div>
            </div>
            {{ form_row(form.cast) }}
            <div class=\"genre-grid\">{{ form_row(form.genres) }}</div>
            {{ form_row(form.synopsis) }}
        </div>
        <div class=\"col-md-4\">
            <div class=\"poster-preview mb-2\">
                <img data-image-preview-target=\"output\" alt=\"Poster preview\" class=\"poster {{ movie is defined and movie.posterFilename ? \x27\x27 : \x27d-none\x27 }}\"
                     src=\"{{ movie is defined and movie.posterFilename ? upload_url(movie.posterFilename) : \x27\x27 }}\">
            </div>
            {{ form_row(form.posterFile) }}
        </div>
    </div>
    {{ include(\x27_partials/_people_datalist.html.twig\x27) }}
    <div class=\"d-flex gap-2 mt-3\">
        <button type=\"submit\" class=\"btn btn-warning px-4\">{{ button_label }}</button>
        <a href=\"{{ movie is defined ? path(\x27app_movie_show\x27, {slug: movie.slug}) : path(\x27app_movie_index\x27) }}\" class=\"btn btn-outline-secondary\">Cancel</a>
    </div>
{{ form_end(form) }}
", "movie/_form.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\movie\\_form.html.twig");
    }
}
