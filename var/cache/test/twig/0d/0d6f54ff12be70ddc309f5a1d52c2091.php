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

/* _partials/_reactions.html.twig */
class __TwigTemplate_8c055505882b67e48405e15db5f6eae2 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_reactions.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_reactions.html.twig"));

        // line 10
        $context["types"] = App\Enum\ReactionType::cases();
        // line 11
        if ((null === (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 11, $this->source); })()))) {
            // line 12
            yield "    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 12, $this->source); })()), "reactionCount", [], "any", false, false, false, 12) > 0)) {
                yield "<span class=\"small text-body-secondary\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 12, $this->source); })()), "reactionCount", [], "any", false, false, false, 12), "html", null, true);
                yield " ";
                yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 12, $this->source); })()), "reactionCount", [], "any", false, false, false, 12) == 1)) ? ("reaction") : ("reactions"));
                yield "</span>";
            }
        } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_REACT",         // line 13
(isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 13, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "    <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_react", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 14, $this->source); })()), "id", [], "any", false, false, false, 14)]), "html", null, true);
            yield "\" class=\"reactions\" aria-label=\"React to this review\"
          data-controller=\"reactions\" data-action=\"submit->reactions#submit\" data-reactions-mine-value=\"";
            // line 15
            yield (string) $this->escaper->escape((isset($context["mine"]) || array_key_exists("mine", $context) ? $context["mine"] : (function () { throw new RuntimeError('Variable "mine" does not exist.', 15, $this->source); })()), "html", null, true);
            yield "\">
        <input type=\"hidden\" name=\"_token\" value=\"";
            // line 16
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("react-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 16, $this->source); })()), "id", [], "any", false, false, false, 16))), "html", null, true);
            yield "\">
        ";
            // line 17
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["types"]) || array_key_exists("types", $context) ? $context["types"] : (function () { throw new RuntimeError('Variable "types" does not exist.', 17, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["type"]) {
                // line 18
                yield "            ";
                $context["n"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["counts"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 18), [], "array", true, true, false, 18) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 18, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 18), [], "array", false, false, false, 18)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 18, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 18), [], "array", false, false, false, 18)) : (0));
                // line 19
                yield "            <button type=\"submit\" name=\"type\" value=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 19), "html", null, true);
                yield "\" class=\"reaction-btn\" data-reactions-target=\"button\" data-count=\"";
                yield (string) $this->escaper->escape((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 19, $this->source); })()), "html", null, true);
                yield "\"
                    aria-pressed=\"";
                // line 20
                yield (string) ((((isset($context["mine"]) || array_key_exists("mine", $context) ? $context["mine"] : (function () { throw new RuntimeError('Variable "mine" does not exist.', 20, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 20))) ? ("true") : ("false"));
                yield "\" title=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "label", [], "any", false, false, false, 20), "html", null, true);
                yield "\">
                <span aria-hidden=\"true\">";
                // line 21
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "emoji", [], "any", false, false, false, 21), "html", null, true);
                yield "</span><span class=\"visually-hidden\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "label", [], "any", false, false, false, 21), "html", null, true);
                yield "</span>
                <span class=\"reaction-btn__count\" data-count>";
                // line 22
                yield (string) $this->escaper->escape((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 22, $this->source); })()), "html", null, true);
                yield "</span>
            </button>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['type'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 25
            yield "    </form>
";
        } else {
            // line 27
            yield "    <ul class=\"reactions reactions--readonly list-unstyled\" aria-label=\"Reactions\">
        ";
            // line 28
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["types"]) || array_key_exists("types", $context) ? $context["types"] : (function () { throw new RuntimeError('Variable "types" does not exist.', 28, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["type"]) {
                // line 29
                yield "            ";
                $context["n"] = (((CoreExtension::getAttribute($this->env, $this->source, ($context["counts"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 29), [], "array", true, true, false, 29) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 29, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 29), [], "array", false, false, false, 29)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 29, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["type"], "value", [], "any", false, false, false, 29), [], "array", false, false, false, 29)) : (0));
                // line 30
                yield "            <li class=\"reaction-btn\" data-count=\"";
                yield (string) $this->escaper->escape((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 30, $this->source); })()), "html", null, true);
                yield "\" title=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "label", [], "any", false, false, false, 30), "html", null, true);
                yield "\">
                <span aria-hidden=\"true\">";
                // line 31
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "emoji", [], "any", false, false, false, 31), "html", null, true);
                yield "</span><span class=\"visually-hidden\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["type"], "label", [], "any", false, false, false, 31), "html", null, true);
                yield "</span>
                <span class=\"reaction-btn__count\">";
                // line 32
                yield (string) $this->escaper->escape((isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 32, $this->source); })()), "html", null, true);
                yield "</span>
            </li>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['type'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 35
            yield "    </ul>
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
        return "_partials/_reactions.html.twig";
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
        return array (  154 => 35,  144 => 32,  138 => 31,  131 => 30,  128 => 29,  124 => 28,  121 => 27,  117 => 25,  107 => 22,  101 => 21,  95 => 20,  88 => 19,  85 => 18,  81 => 17,  77 => 16,  73 => 15,  68 => 14,  66 => 13,  57 => 12,  55 => 11,  53 => 10,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    Reaction bar for one review. Params:
      review   Review entity
      counts   {type: n} for this review, or null when the page did not load counts (then only the total shows)
      mine     the viewer\x27s current reaction type, or \x27\x27

    Members who may react get one form with a submit button per type (works without JavaScript);
    reactions_controller.js upgrades it to fetch(). Everyone else sees read-only counts.
#}
{% set types = enum_cases(\x27App\\\\Enum\\\\ReactionType\x27) %}
{% if counts is null %}
    {% if review.reactionCount > 0 %}<span class=\"small text-body-secondary\">{{ review.reactionCount }} {{ review.reactionCount == 1 ? \x27reaction\x27 : \x27reactions\x27 }}</span>{% endif %}
{% elseif is_granted(\x27REVIEW_REACT\x27, review) %}
    <form method=\"post\" action=\"{{ path(\x27app_review_react\x27, {id: review.id}) }}\" class=\"reactions\" aria-label=\"React to this review\"
          data-controller=\"reactions\" data-action=\"submit->reactions#submit\" data-reactions-mine-value=\"{{ mine }}\">
        <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27react-\x27 ~ review.id) }}\">
        {% for type in types %}
            {% set n = counts[type.value] ?? 0 %}
            <button type=\"submit\" name=\"type\" value=\"{{ type.value }}\" class=\"reaction-btn\" data-reactions-target=\"button\" data-count=\"{{ n }}\"
                    aria-pressed=\"{{ mine == type.value ? \x27true\x27 : \x27false\x27 }}\" title=\"{{ type.label }}\">
                <span aria-hidden=\"true\">{{ type.emoji }}</span><span class=\"visually-hidden\">{{ type.label }}</span>
                <span class=\"reaction-btn__count\" data-count>{{ n }}</span>
            </button>
        {% endfor %}
    </form>
{% else %}
    <ul class=\"reactions reactions--readonly list-unstyled\" aria-label=\"Reactions\">
        {% for type in types %}
            {% set n = counts[type.value] ?? 0 %}
            <li class=\"reaction-btn\" data-count=\"{{ n }}\" title=\"{{ type.label }}\">
                <span aria-hidden=\"true\">{{ type.emoji }}</span><span class=\"visually-hidden\">{{ type.label }}</span>
                <span class=\"reaction-btn__count\">{{ n }}</span>
            </li>
        {% endfor %}
    </ul>
{% endif %}
", "_partials/_reactions.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_reactions.html.twig");
    }
}
