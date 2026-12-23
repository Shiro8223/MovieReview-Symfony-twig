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

/* _partials/_delete_review_form.html.twig */
class __TwigTemplate_7db43a8cc33dd8964a478bc37c822bc1 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_delete_review_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_delete_review_form.html.twig"));

        // line 6
        yield "<form method=\"post\" action=\"";
        yield (string) $this->escaper->escape((isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 6, $this->source); })()), "html", null, true);
        yield "\" class=\"d-inline\"
      data-controller=\"confirm\" data-action=\"confirm#ask\"
      data-confirm-title-value=\"Delete this review?\"
      data-confirm-message-value=\"It will be removed permanently, together with its reactions. This cannot be undone.\"
      data-confirm-button-value=\"Delete review\">
    <input type=\"hidden\" name=\"_token\" value=\"";
        // line 11
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken((isset($context["token_id"]) || array_key_exists("token_id", $context) ? $context["token_id"] : (function () { throw new RuntimeError('Variable "token_id" does not exist.', 11, $this->source); })())), "html", null, true);
        yield "\">
    ";
        // line 12
        if ((($tmp = ((array_key_exists("redirect", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["redirect"]) || array_key_exists("redirect", $context) ? $context["redirect"] : (function () { throw new RuntimeError('Variable "redirect" does not exist.', 12, $this->source); })()), null)) : (null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<input type=\"hidden\" name=\"redirect\" value=\"";
            yield (string) $this->escaper->escape((isset($context["redirect"]) || array_key_exists("redirect", $context) ? $context["redirect"] : (function () { throw new RuntimeError('Variable "redirect" does not exist.', 12, $this->source); })()), "html", null, true);
            yield "\">";
        }
        // line 13
        yield "    <button type=\"submit\" class=\"";
        yield (string) $this->escaper->escape(((array_key_exists("btn_class", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["btn_class"]) || array_key_exists("btn_class", $context) ? $context["btn_class"] : (function () { throw new RuntimeError('Variable "btn_class" does not exist.', 13, $this->source); })()), "btn btn-sm btn-outline-danger")) : ("btn btn-sm btn-outline-danger")), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(((array_key_exists("label", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["label"]) || array_key_exists("label", $context) ? $context["label"] : (function () { throw new RuntimeError('Variable "label" does not exist.', 13, $this->source); })()), "Delete")) : ("Delete")), "html", null, true);
        yield "</button>
</form>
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
        return "_partials/_delete_review_form.html.twig";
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
        return array (  72 => 13,  66 => 12,  62 => 11,  53 => 6,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    Delete button for a film review or director review, confirmed in the site\x27s dialog (confirm_controller.js).
    Params: action, token_id, redirect (local path to return to, optional), label (default \"Delete\"),
            btn_class (default \"btn btn-sm btn-outline-danger\")
#}
<form method=\"post\" action=\"{{ action }}\" class=\"d-inline\"
      data-controller=\"confirm\" data-action=\"confirm#ask\"
      data-confirm-title-value=\"Delete this review?\"
      data-confirm-message-value=\"It will be removed permanently, together with its reactions. This cannot be undone.\"
      data-confirm-button-value=\"Delete review\">
    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(token_id) }}\">
    {% if redirect|default(null) %}<input type=\"hidden\" name=\"redirect\" value=\"{{ redirect }}\">{% endif %}
    <button type=\"submit\" class=\"{{ btn_class|default(\x27btn btn-sm btn-outline-danger\x27) }}\">{{ label|default(\x27Delete\x27) }}</button>
</form>
", "_partials/_delete_review_form.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_delete_review_form.html.twig");
    }
}
