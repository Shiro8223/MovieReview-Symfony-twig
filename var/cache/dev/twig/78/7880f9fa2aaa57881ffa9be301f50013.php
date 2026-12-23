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

/* @AwdRating/summary.html.twig */
class __TwigTemplate_c1768ce049f872d492c85fdb60ea6937 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@AwdRating/summary.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@AwdRating/summary.html.twig"));

        // line 2
        yield "<div class=\"awd-summary\">
    ";
        // line 3
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 3, $this->source); })()), "isEmpty", [], "any", false, false, false, 3)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 4
            yield "        <p class=\"awd-summary__empty\">No ratings yet.</p>
    ";
        } else {
            // line 6
            yield "        <ol class=\"awd-summary__bars\" reversed>
            ";
            // line 7
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 7, $this->source); })()), "scale", [], "any", false, false, false, 7), 1));
            foreach ($context['_seq'] as $context["_key"] => $context["stars"]) {
                // line 8
                yield "                ";
                $context["pct"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 8, $this->source); })()), "percentageFor", [$context["stars"]], "method", false, false, false, 8);
                // line 9
                yield "                <li class=\"awd-summary__row\">
                    <span class=\"awd-summary__label\">";
                // line 10
                yield (string) $this->escaper->escape($context["stars"], "html", null, true);
                yield "&#9733;</span>
                    <span class=\"awd-summary__track\" role=\"progressbar\" aria-valuemin=\"0\" aria-valuemax=\"100\"
                          aria-valuenow=\"";
                // line 12
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::round((isset($context["pct"]) || array_key_exists("pct", $context) ? $context["pct"] : (function () { throw new RuntimeError('Variable "pct" does not exist.', 12, $this->source); })())), "html", null, true);
                yield "\" aria-label=\"";
                yield (string) $this->escaper->escape($context["stars"], "html", null, true);
                yield " star ratings: ";
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::round((isset($context["pct"]) || array_key_exists("pct", $context) ? $context["pct"] : (function () { throw new RuntimeError('Variable "pct" does not exist.', 12, $this->source); })())), "html", null, true);
                yield " percent\">
                        <span class=\"awd-summary__fill\" style=\"width: ";
                // line 13
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["pct"]) || array_key_exists("pct", $context) ? $context["pct"] : (function () { throw new RuntimeError('Variable "pct" does not exist.', 13, $this->source); })()), 1, ".", ""), "html", null, true);
                yield "%\"></span>
                    </span>
                    <span class=\"awd-summary__count\">";
                // line 15
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["summary"]) || array_key_exists("summary", $context) ? $context["summary"] : (function () { throw new RuntimeError('Variable "summary" does not exist.', 15, $this->source); })()), "distribution", [], "any", false, false, false, 15), $context["stars"], [], "array", false, false, false, 15), "html", null, true);
                yield "</span>
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['stars'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 18
            yield "        </ol>
    ";
        }
        // line 20
        yield "</div>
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
        return "@AwdRating/summary.html.twig";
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
        return array (  107 => 20,  103 => 18,  93 => 15,  88 => 13,  80 => 12,  75 => 10,  72 => 9,  69 => 8,  65 => 7,  62 => 6,  58 => 4,  56 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#- Rating histogram for an Awd\\RatingBundle\\Model\\RatingSummary -#}
<div class=\"awd-summary\">
    {% if summary.isEmpty %}
        <p class=\"awd-summary__empty\">No ratings yet.</p>
    {% else %}
        <ol class=\"awd-summary__bars\" reversed>
            {% for stars in summary.scale..1 %}
                {% set pct = summary.percentageFor(stars) %}
                <li class=\"awd-summary__row\">
                    <span class=\"awd-summary__label\">{{ stars }}&#9733;</span>
                    <span class=\"awd-summary__track\" role=\"progressbar\" aria-valuemin=\"0\" aria-valuemax=\"100\"
                          aria-valuenow=\"{{ pct|round }}\" aria-label=\"{{ stars }} star ratings: {{ pct|round }} percent\">
                        <span class=\"awd-summary__fill\" style=\"width: {{ pct|number_format(1, \x27.\x27, \x27\x27) }}%\"></span>
                    </span>
                    <span class=\"awd-summary__count\">{{ summary.distribution[stars] }}</span>
                </li>
            {% endfor %}
        </ol>
    {% endif %}
</div>
", "@AwdRating/summary.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\packages\\rating-bundle\\templates\\summary.html.twig");
    }
}
