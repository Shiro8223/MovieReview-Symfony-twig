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

/* director/index.html.twig */
class __TwigTemplate_898aeebb502afebd80109e94e2961dc3 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'meta_description' => [$this, 'block_meta_description'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Directors";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_description(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        yield "Every director on ";
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 4, $this->source); })()), "html", null, true);
        yield ", with member ratings of their work and of their films.";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 7
        yield "    <div class=\"d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3\">
        <div>
            <h1 class=\"h3 mb-1\">Directors</h1>
            <p class=\"text-body-secondary small mb-0\">
                ";
        // line 11
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["directors"]) || array_key_exists("directors", $context) ? $context["directors"] : (function () { throw new RuntimeError('Variable "directors" does not exist.', 11, $this->source); })())), "html", null, true);
        yield " film-makers. Members review a director\x27s whole body of work here; film ratings come from the reviews of each film.
            </p>
        </div>
        <form method=\"get\" class=\"d-flex align-items-center gap-2\" data-controller=\"autosubmit\">
            <label for=\"director-sort\" class=\"small text-nowrap\">Sort by</label>
            <select id=\"director-sort\" name=\"sort\" class=\"form-select form-select-sm\" data-action=\"autosubmit#submit\">
                ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::constant("App\\Service\\DirectorStatistics::SORTS"));
        foreach ($context['_seq'] as $context["label"] => $context["value"]) {
            // line 18
            yield "                    <option value=\"";
            yield (string) $this->escaper->escape($context["value"], "html", null, true);
            yield "\" ";
            yield (string) ((($context["value"] == (isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 18, $this->source); })()))) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</option>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['value'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 20
        yield "            </select>
            <noscript><button class=\"btn btn-sm btn-secondary\">Go</button></noscript>
        </form>
    </div>

    ";
        // line 25
        if (((isset($context["sort"]) || array_key_exists("sort", $context) ? $context["sort"] : (function () { throw new RuntimeError('Variable "sort" does not exist.', 25, $this->source); })()) == "top")) {
            // line 26
            yield "        <p class=\"small text-body-secondary\">Top rated uses the same Bayesian weighted rating as films, so a director needs several reviews to reach the top. Unreviewed directors are listed last.</p>
    ";
        }
        // line 28
        yield "
    <div class=\"row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3\">
        ";
        // line 30
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["directors"]) || array_key_exists("directors", $context) ? $context["directors"] : (function () { throw new RuntimeError('Variable "directors" does not exist.', 30, $this->source); })()));
        $context['_iterated'] = false;
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
            // line 31
            yield "            <div class=\"col\">";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "director/_director_card.html.twig", ["row" => $context["row"]]);
            yield "</div>
        ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        // line 32
        if (!$context['_iterated']) {
            // line 33
            yield "            <p class=\"text-body-secondary\">No directors yet. Add a film and its director appears here.</p>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['row'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 35
        yield "    </div>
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
        return "director/index.html.twig";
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
        return array (  224 => 35,  216 => 33,  214 => 32,  199 => 31,  181 => 30,  177 => 28,  173 => 26,  171 => 25,  164 => 20,  150 => 18,  146 => 17,  137 => 11,  131 => 7,  118 => 6,  93 => 4,  70 => 3,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Directors{% endblock %}
{% block meta_description %}Every director on {{ site_name }}, with member ratings of their work and of their films.{% endblock %}

{% block body %}
    <div class=\"d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3\">
        <div>
            <h1 class=\"h3 mb-1\">Directors</h1>
            <p class=\"text-body-secondary small mb-0\">
                {{ directors|length }} film-makers. Members review a director\x27s whole body of work here; film ratings come from the reviews of each film.
            </p>
        </div>
        <form method=\"get\" class=\"d-flex align-items-center gap-2\" data-controller=\"autosubmit\">
            <label for=\"director-sort\" class=\"small text-nowrap\">Sort by</label>
            <select id=\"director-sort\" name=\"sort\" class=\"form-select form-select-sm\" data-action=\"autosubmit#submit\">
                {% for label, value in constant(\x27App\\\\Service\\\\DirectorStatistics::SORTS\x27) %}
                    <option value=\"{{ value }}\" {{ value == sort ? \x27selected\x27 }}>{{ label }}</option>
                {% endfor %}
            </select>
            <noscript><button class=\"btn btn-sm btn-secondary\">Go</button></noscript>
        </form>
    </div>

    {% if sort == \x27top\x27 %}
        <p class=\"small text-body-secondary\">Top rated uses the same Bayesian weighted rating as films, so a director needs several reviews to reach the top. Unreviewed directors are listed last.</p>
    {% endif %}

    <div class=\"row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3\">
        {% for row in directors %}
            <div class=\"col\">{{ include(\x27director/_director_card.html.twig\x27, {row: row}) }}</div>
        {% else %}
            <p class=\"text-body-secondary\">No directors yet. Add a film and its director appears here.</p>
        {% endfor %}
    </div>
{% endblock %}
", "director/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\director\\index.html.twig");
    }
}
