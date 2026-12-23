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

/* _partials/_add_movie_card.html.twig */
class __TwigTemplate_27126b1863b79718dbcce1db3b20d9d7 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_add_movie_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_add_movie_card.html.twig"));

        // line 2
        yield "<a class=\"add-movie-card\" href=\"";
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_new", (((($tmp = ((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 2, $this->source); })()), "")) : (""))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (["title" => (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 2, $this->source); })())]) : ([]))), "html", null, true);
        yield "\">
    <span class=\"add-movie-card__art\" aria-hidden=\"true\"><span class=\"add-movie-card__plus\">+</span></span>
    <span class=\"add-movie-card__body\">
        <span class=\"d-block h6 mb-1\">Add a movie</span>
        <span class=\"d-block small text-body-secondary\">";
        // line 6
        yield (string) (((($tmp = ((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 6, $this->source); })()), "")) : (""))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape(((("Add \"" . (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 6, $this->source); })())) . "\" to ") . (isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 6, $this->source); })())), "html", null, true)) : ("Can\x27t find a film? Add it, then review it."));
        yield "</span>
    </span>
</a>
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
        return "_partials/_add_movie_card.html.twig";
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
        return array (  61 => 6,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# \"Add a movie\" template tile: looks like an empty film card with a plus where the poster would be. Params: title (optional prefill) #}
<a class=\"add-movie-card\" href=\"{{ path(\x27app_movie_new\x27, title|default(\x27\x27) ? {title: title} : {}) }}\">
    <span class=\"add-movie-card__art\" aria-hidden=\"true\"><span class=\"add-movie-card__plus\">+</span></span>
    <span class=\"add-movie-card__body\">
        <span class=\"d-block h6 mb-1\">Add a movie</span>
        <span class=\"d-block small text-body-secondary\">{{ title|default(\x27\x27) ? \x27Add \"\x27 ~ title ~ \x27\" to \x27 ~ site_name : \x27Can\\\x27t find a film? Add it, then review it.\x27 }}</span>
    </span>
</a>
", "_partials/_add_movie_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_add_movie_card.html.twig");
    }
}
