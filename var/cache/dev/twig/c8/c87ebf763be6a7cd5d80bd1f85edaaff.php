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

/* _partials/_report_form.html.twig */
class __TwigTemplate_91241ebaef67150c70268fa6cc447f21 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_report_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_report_form.html.twig"));

        // line 5
        if ((($tmp = (isset($context["reported"]) || array_key_exists("reported", $context) ? $context["reported"] : (function () { throw new RuntimeError('Variable "reported" does not exist.', 5, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield "    <span class=\"report-done small text-body-secondary\"><span aria-hidden=\"true\">⚑</span> Reported</span>
";
        } else {
            // line 8
            yield "    <details class=\"report\">
        <summary class=\"report__toggle\"><span aria-hidden=\"true\">⚑</span> Report</summary>
        <form method=\"post\" action=\"";
            // line 10
            yield (string) $this->escaper->escape((isset($context["action"]) || array_key_exists("action", $context) ? $context["action"] : (function () { throw new RuntimeError('Variable "action" does not exist.', 10, $this->source); })()), "html", null, true);
            yield "\" class=\"report__form\">
            <input type=\"hidden\" name=\"_token\" value=\"";
            // line 11
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken((isset($context["token_id"]) || array_key_exists("token_id", $context) ? $context["token_id"] : (function () { throw new RuntimeError('Variable "token_id" does not exist.', 11, $this->source); })())), "html", null, true);
            yield "\">
            <fieldset>
                <legend class=\"small fw-semibold mb-1\">Why should a moderator look at this?</legend>
                ";
            // line 14
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(App\Enum\ReportReason::cases());
            foreach ($context['_seq'] as $context["_key"] => $context["reason"]) {
                // line 15
                yield "                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"radio\" name=\"reason\" value=\"";
                // line 16
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["reason"], "value", [], "any", false, false, false, 16), "html", null, true);
                yield "\" id=\"";
                yield (string) $this->escaper->escape((isset($context["form_id"]) || array_key_exists("form_id", $context) ? $context["form_id"] : (function () { throw new RuntimeError('Variable "form_id" does not exist.', 16, $this->source); })()), "html", null, true);
                yield "-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["reason"], "value", [], "any", false, false, false, 16), "html", null, true);
                yield "\" required>
                        <label class=\"form-check-label small\" for=\"";
                // line 17
                yield (string) $this->escaper->escape((isset($context["form_id"]) || array_key_exists("form_id", $context) ? $context["form_id"] : (function () { throw new RuntimeError('Variable "form_id" does not exist.', 17, $this->source); })()), "html", null, true);
                yield "-";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["reason"], "value", [], "any", false, false, false, 17), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["reason"], "label", [], "any", false, false, false, 17), "html", null, true);
                yield "</label>
                    </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['reason'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 20
            yield "            </fieldset>
            <button type=\"submit\" class=\"btn btn-sm btn-warning mt-2\">Send report</button>
        </form>
    </details>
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
        return "_partials/_report_form.html.twig";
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
        return array (  102 => 20,  88 => 17,  80 => 16,  77 => 15,  73 => 14,  67 => 11,  63 => 10,  59 => 8,  55 => 6,  53 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    \"Report\" for a review. A native <details> disclosure (keyboard and screen-reader friendly, no JavaScript):
    the summary opens a small form with a required reason. Params: action, token_id, reported (bool), form_id
#}
{% if reported %}
    <span class=\"report-done small text-body-secondary\"><span aria-hidden=\"true\">⚑</span> Reported</span>
{% else %}
    <details class=\"report\">
        <summary class=\"report__toggle\"><span aria-hidden=\"true\">⚑</span> Report</summary>
        <form method=\"post\" action=\"{{ action }}\" class=\"report__form\">
            <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(token_id) }}\">
            <fieldset>
                <legend class=\"small fw-semibold mb-1\">Why should a moderator look at this?</legend>
                {% for reason in enum_cases(\x27App\\\\Enum\\\\ReportReason\x27) %}
                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"radio\" name=\"reason\" value=\"{{ reason.value }}\" id=\"{{ form_id }}-{{ reason.value }}\" required>
                        <label class=\"form-check-label small\" for=\"{{ form_id }}-{{ reason.value }}\">{{ reason.label }}</label>
                    </div>
                {% endfor %}
            </fieldset>
            <button type=\"submit\" class=\"btn btn-sm btn-warning mt-2\">Send report</button>
        </form>
    </details>
{% endif %}
", "_partials/_report_form.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_report_form.html.twig");
    }
}
