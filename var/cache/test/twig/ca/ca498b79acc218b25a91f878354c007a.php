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

/* moderation/_visibility_form.html.twig */
class __TwigTemplate_9f9f5964a2859c6df5421cdab147e8fc extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "moderation/_visibility_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "moderation/_visibility_form.html.twig"));

        // line 7
        $context["action"] = ((array_key_exists("action", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 7, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_visibility", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 7, $this->source); })()), "id", [], "any", false, false, false, 7)]))) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_visibility", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 7, $this->source); })()), "id", [], "any", false, false, false, 7)])));
        // line 8
        $context["token_id"] = ((array_key_exists("token_id", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["token_id"]) || array_key_exists("token_id", $context) ? $context["token_id"] : (function () { throw new RuntimeError('Variable "token_id" does not exist.', 8, $this->source); })()), ("moderate-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8)))) : (("moderate-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8))));
        // line 9
        $context["field_id"] = ("note-" . (isset($context["token_id"]) || array_key_exists("token_id", $context) ? $context["token_id"] : (function () { throw new RuntimeError('Variable "token_id" does not exist.', 9, $this->source); })()));
        // line 10
        yield "<form method=\"post\" action=\"";
        yield (string) $this->escaper->escape((isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 10, $this->source); })()), "html", null, true);
        yield "\" class=\"d-inline-flex gap-1\">
    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 11
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken((isset($context["token_id"]) || array_key_exists("token_id", $context) ? $context["token_id"] : (function () { throw new RuntimeError('Variable "token_id" does not exist.', 11, $this->source); })())), "html", null, true);
        yield "\">
    <input type=\"hidden\" name=\"redirect\" value=\"";
        // line 12
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "request", [], "any", false, false, false, 12), "requestUri", [], "any", false, false, false, 12), "html", null, true);
        yield "\">
    ";
        // line 13
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 13, $this->source); })()), "hidden", [], "any", false, false, false, 13)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "        <button type=\"submit\" class=\"btn btn-sm btn-outline-info\">Restore</button>
    ";
        } else {
            // line 16
            yield "        <label class=\"visually-hidden\" for=\"";
            yield (string) $this->escaper->escape((isset($context["field_id"]) || array_key_exists("field_id", $context) ? $context["field_id"] : (function () { throw new RuntimeError('Variable "field_id" does not exist.', 16, $this->source); })()), "html", null, true);
            yield "\">Reason for hiding</label>
        <input id=\"";
            // line 17
            yield (string) $this->escaper->escape((isset($context["field_id"]) || array_key_exists("field_id", $context) ? $context["field_id"] : (function () { throw new RuntimeError('Variable "field_id" does not exist.', 17, $this->source); })()), "html", null, true);
            yield "\" type=\"text\" name=\"note\" maxlength=\"255\" class=\"form-control form-control-sm\" placeholder=\"Reason (optional)\">
        <button type=\"submit\" class=\"btn btn-sm btn-outline-warning text-nowrap\">Hide</button>
    ";
        }
        // line 20
        yield "</form>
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
        return "moderation/_visibility_form.html.twig";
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
        return array (  89 => 20,  83 => 17,  78 => 16,  74 => 14,  72 => 13,  68 => 12,  64 => 11,  59 => 10,  57 => 9,  55 => 8,  53 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    Hide/restore any kind of review. Params:
      review     Review or DirectorReview
      action     form URL (defaults to the movie-review route)
      token_id   CSRF token id (defaults to the movie-review id)
#}
{% set action = action|default(path(\x27app_moderation_visibility\x27, {id: review.id})) %}
{% set token_id = token_id|default(\x27moderate-\x27 ~ review.id) %}
{% set field_id = \x27note-\x27 ~ token_id %}
<form method=\"post\" action=\"{{ action }}\" class=\"d-inline-flex gap-1\">
    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(token_id) }}\">
    <input type=\"hidden\" name=\"redirect\" value=\"{{ app.request.requestUri }}\">
    {% if review.hidden %}
        <button type=\"submit\" class=\"btn btn-sm btn-outline-info\">Restore</button>
    {% else %}
        <label class=\"visually-hidden\" for=\"{{ field_id }}\">Reason for hiding</label>
        <input id=\"{{ field_id }}\" type=\"text\" name=\"note\" maxlength=\"255\" class=\"form-control form-control-sm\" placeholder=\"Reason (optional)\">
        <button type=\"submit\" class=\"btn btn-sm btn-outline-warning text-nowrap\">Hide</button>
    {% endif %}
</form>
", "moderation/_visibility_form.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\moderation\\_visibility_form.html.twig");
    }
}
