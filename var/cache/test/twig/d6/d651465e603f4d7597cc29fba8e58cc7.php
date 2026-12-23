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

/* review/write.html.twig */
class __TwigTemplate_a4ef7896b8beb239a8284c99011a03fd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/write.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "review/write.html.twig"));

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

        yield "Write a review";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 5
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

        // line 6
        yield "    <div class=\"results-bar mb-3\">
        <div>
            <h1 class=\"h3 mb-1\">Write a review</h1>
            <p class=\"text-body-secondary mb-0\">Pick a film you\x27ve seen. Films you\x27ve already reviewed are left out.</p>
        </div>
        <form method=\"get\" class=\"d-flex gap-2\" role=\"search\">
            <label class=\"visually-hidden\" for=\"write-q\">Find a film to review</label>
            <input id=\"write-q\" type=\"search\" name=\"q\" class=\"form-control\" value=\"";
        // line 13
        yield (string) $this->escaper->escape((isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 13, $this->source); })()), "html", null, true);
        yield "\" placeholder=\"Title, director or actor\">
            <button type=\"submit\" class=\"btn btn-warning\">Find</button>
        </form>
    </div>

    ";
        // line 18
        if ((($tmp = (isset($context["watched_unreviewed"]) || array_key_exists("watched_unreviewed", $context) ? $context["watched_unreviewed"] : (function () { throw new RuntimeError('Variable "watched_unreviewed" does not exist.', 18, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 19
            yield "        <section class=\"mb-4\" aria-labelledby=\"watched-unreviewed-heading\">
            <h2 id=\"watched-unreviewed-heading\" class=\"h5\">Watched but not reviewed yet</h2>
            <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
                ";
            // line 22
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["watched_unreviewed"]) || array_key_exists("watched_unreviewed", $context) ? $context["watched_unreviewed"] : (function () { throw new RuntimeError('Variable "watched_unreviewed" does not exist.', 22, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["movie"]) {
                // line 23
                yield "                    <div class=\"col\">";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "review/_pick_card.html.twig", ["movie" => $context["movie"]]);
                yield "</div>
                ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['movie'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 25
            yield "            </div>
        </section>
    ";
        }
        // line 28
        yield "
    <section aria-labelledby=\"pick-heading\">
        <div class=\"results-bar mb-3\">
            <h2 id=\"pick-heading\" class=\"h5 mb-0\">";
        // line 31
        yield (string) (((($tmp = (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 31, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->escaper->escape((("Films matching \"" . (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 31, $this->source); })())) . "\""), "html", null, true)) : ("All films you haven\x27t reviewed"));
        yield " <span class=\"text-body-secondary fw-normal small\">(";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["films"]) || array_key_exists("films", $context) ? $context["films"] : (function () { throw new RuntimeError('Variable "films" does not exist.', 31, $this->source); })()), "totalItemCount", [], "any", false, false, false, 31), "html", null, true);
        yield ")</span></h2>
            <nav aria-label=\"Film pages (top)\">";
        // line 32
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["films"]) || array_key_exists("films", $context) ? $context["films"] : (function () { throw new RuntimeError('Variable "films" does not exist.', 32, $this->source); })()));
        yield "</nav>
        </div>
        <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
            <div class=\"col\">";
        // line 35
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_add_movie_card.html.twig", ["title" => (isset($context["q"]) || array_key_exists("q", $context) ? $context["q"] : (function () { throw new RuntimeError('Variable "q" does not exist.', 35, $this->source); })())]);
        yield "</div>
            ";
        // line 36
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["films"]) || array_key_exists("films", $context) ? $context["films"] : (function () { throw new RuntimeError('Variable "films" does not exist.', 36, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["movie"]) {
            // line 37
            yield "                <div class=\"col\">";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "review/_pick_card.html.twig", ["movie" => $context["movie"]]);
            yield "</div>
            ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['movie'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 39
        yield "        </div>
    </section>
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
        return "review/write.html.twig";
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
        return array (  225 => 39,  207 => 37,  190 => 36,  186 => 35,  180 => 32,  174 => 31,  169 => 28,  164 => 25,  146 => 23,  129 => 22,  124 => 19,  122 => 18,  114 => 13,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Write a review{% endblock %}

{% block body %}
    <div class=\"results-bar mb-3\">
        <div>
            <h1 class=\"h3 mb-1\">Write a review</h1>
            <p class=\"text-body-secondary mb-0\">Pick a film you\x27ve seen. Films you\x27ve already reviewed are left out.</p>
        </div>
        <form method=\"get\" class=\"d-flex gap-2\" role=\"search\">
            <label class=\"visually-hidden\" for=\"write-q\">Find a film to review</label>
            <input id=\"write-q\" type=\"search\" name=\"q\" class=\"form-control\" value=\"{{ q }}\" placeholder=\"Title, director or actor\">
            <button type=\"submit\" class=\"btn btn-warning\">Find</button>
        </form>
    </div>

    {% if watched_unreviewed %}
        <section class=\"mb-4\" aria-labelledby=\"watched-unreviewed-heading\">
            <h2 id=\"watched-unreviewed-heading\" class=\"h5\">Watched but not reviewed yet</h2>
            <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
                {% for movie in watched_unreviewed %}
                    <div class=\"col\">{{ include(\x27review/_pick_card.html.twig\x27, {movie: movie}) }}</div>
                {% endfor %}
            </div>
        </section>
    {% endif %}

    <section aria-labelledby=\"pick-heading\">
        <div class=\"results-bar mb-3\">
            <h2 id=\"pick-heading\" class=\"h5 mb-0\">{{ q ? \x27Films matching \"\x27 ~ q ~ \x27\"\x27 : \x27All films you haven\\\x27t reviewed\x27 }} <span class=\"text-body-secondary fw-normal small\">({{ films.totalItemCount }})</span></h2>
            <nav aria-label=\"Film pages (top)\">{{ knp_pagination_render(films) }}</nav>
        </div>
        <div class=\"row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3\">
            <div class=\"col\">{{ include(\x27_partials/_add_movie_card.html.twig\x27, {title: q}) }}</div>
            {% for movie in films %}
                <div class=\"col\">{{ include(\x27review/_pick_card.html.twig\x27, {movie: movie}) }}</div>
            {% endfor %}
        </div>
    </section>
{% endblock %}
", "review/write.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\review\\write.html.twig");
    }
}
