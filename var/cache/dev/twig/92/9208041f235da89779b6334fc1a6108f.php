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

/* @AwdRating/form/star_rating_widget.html.twig */
class __TwigTemplate_de8fc4b2c11e43a47958e42998eef83c extends Template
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
            'star_rating_widget' => [$this, 'block_star_rating_widget'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@AwdRating/form/star_rating_widget.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@AwdRating/form/star_rating_widget.html.twig"));

        // line 9
        yield from $this->unwrap()->yieldBlock('star_rating_widget', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_star_rating_widget(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "star_rating_widget"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "star_rating_widget"));

        // line 10
        yield "    <div ";
        yield from         $this->unwrap()->yieldBlock("widget_container_attributes", $context, $blocks);
        yield ">
        <div class=\"awd-star-input\">";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::reverse($this->env->getCharset(), (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })())));
        foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
            // line 13
            yield "<input type=\"radio\"
                       id=\"";
            // line 14
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 14), "id", [], "any", false, false, false, 14), "html", null, true);
            yield "\"
                       name=\"";
            // line 15
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 15), "full_name", [], "any", false, false, false, 15), "html", null, true);
            yield "\"
                       value=\"";
            // line 16
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 16), "value", [], "any", false, false, false, 16), "html", null, true);
            yield "\"
                       class=\"awd-star-input__radio\"
                       ";
            // line 18
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 18), "checked", [], "any", false, false, false, 18)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "checked";
            }
            // line 19
            yield "                       ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 19), "required", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "required";
            }
            // line 20
            yield "                       ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 20), "disabled", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled";
            }
            yield ">
                <label for=\"";
            // line 21
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 21), "id", [], "any", false, false, false, 21), "html", null, true);
            yield "\" class=\"awd-star-input__star\" title=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 21), "label", [], "any", false, false, false, 21), "html", null, true);
            yield "\">
                    <span class=\"awd-visually-hidden\">";
            // line 22
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["child"], "vars", [], "any", false, false, false, 22), "label", [], "any", false, false, false, 22), "html", null, true);
            yield "</span>&#9733;
                </label>";
            // line 24
            CoreExtension::getAttribute($this->env, $this->source, $context["child"], "setRendered", [], "method", false, false, false, 24);
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 26
        yield "</div>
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
        return "@AwdRating/form/star_rating_widget.html.twig";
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
        return array (  135 => 26,  128 => 24,  124 => 22,  118 => 21,  111 => 20,  106 => 19,  102 => 18,  97 => 16,  93 => 15,  89 => 14,  86 => 13,  82 => 12,  77 => 10,  54 => 9,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#-
    Form theme for Awd\\RatingBundle\\Form\\Type\\StarRatingType.

    Radios are emitted in REVERSE order (N..1) and the container uses flex-direction: row-reverse,
    so they display 1..N left-to-right while the CSS general-sibling selector (~) can colour
    \"this star and every lower star\" on :checked / :hover. Pure CSS, keyboard accessible,
    no JavaScript required.
-#}
{% block star_rating_widget %}
    <div {{ block(\x27widget_container_attributes\x27) }}>
        <div class=\"awd-star-input\">
            {%- for child in form|reverse -%}
                <input type=\"radio\"
                       id=\"{{ child.vars.id }}\"
                       name=\"{{ child.vars.full_name }}\"
                       value=\"{{ child.vars.value }}\"
                       class=\"awd-star-input__radio\"
                       {% if child.vars.checked %}checked{% endif %}
                       {% if child.vars.required %}required{% endif %}
                       {% if child.vars.disabled %}disabled{% endif %}>
                <label for=\"{{ child.vars.id }}\" class=\"awd-star-input__star\" title=\"{{ child.vars.label }}\">
                    <span class=\"awd-visually-hidden\">{{ child.vars.label }}</span>&#9733;
                </label>
                {%- do child.setRendered() -%}
            {%- endfor -%}
        </div>
    </div>
{% endblock %}
", "@AwdRating/form/star_rating_widget.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\packages\\rating-bundle\\templates\\form\\star_rating_widget.html.twig");
    }
}
