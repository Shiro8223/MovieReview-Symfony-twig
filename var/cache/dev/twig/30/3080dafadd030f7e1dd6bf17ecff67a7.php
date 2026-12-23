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

/* moderation/index.html.twig */
class __TwigTemplate_636f13819a4a65c0c42d29d2498eaa47 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "moderation/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "moderation/index.html.twig"));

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

        yield "Moderation";
        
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
            <h1 class=\"h3 mb-0\">Moderation</h1>
            <p class=\"small text-body-secondary mb-0\">Reviews are live as soon as they are posted. Mark the fine ones as OK to clear them from the queue; a new report sends a review straight back here.</p>
        </div>
        <nav aria-label=\"Moderation pages\">";
        // line 11
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 11, $this->source); })()));
        yield "</nav>
    </div>

    <ul class=\"nav nav-tabs mb-3\">
        ";
        // line 15
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["movies" => "Movie reviews", "directors" => "Director reviews"]);
        foreach ($context['_seq'] as $context["k"] => $context["label"]) {
            // line 16
            yield "            <li class=\"nav-item\">
                <a class=\"nav-link ";
            // line 17
            yield (string) ((((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 17, $this->source); })()) == $context["k"])) ? ("active") : (""));
            yield "\" ";
            yield (string) ((((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 17, $this->source); })()) == $context["k"])) ? ("aria-current=\"page\"") : (""));
            yield " href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_index", ["filter" => (isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 17, $this->source); })()), "kind" => $context["k"]]), "html", null, true);
            yield "\">
                    ";
            // line 18
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "
                    ";
            // line 19
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 19, $this->source); })()), $context["k"], [], "array", false, false, false, 19), "queue", [], "any", false, false, false, 19)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge text-bg-secondary ms-1\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 19, $this->source); })()), $context["k"], [], "array", false, false, false, 19), "queue", [], "any", false, false, false, 19), "html", null, true);
                yield "<span class=\"visually-hidden\"> waiting</span></span>";
            }
            // line 20
            yield "                    ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 20, $this->source); })()), $context["k"], [], "array", false, false, false, 20), "reported", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge text-bg-danger ms-1\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["counts"]) || array_key_exists("counts", $context) ? $context["counts"] : (function () { throw new RuntimeError('Variable "counts" does not exist.', 20, $this->source); })()), $context["k"], [], "array", false, false, false, 20), "reported", [], "any", false, false, false, 20), "html", null, true);
                yield "<span class=\"visually-hidden\"> reported</span></span>";
            }
            // line 21
            yield "                </a>
            </li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['k'], $context['label'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 24
        yield "    </ul>

    <ul class=\"nav nav-pills small mb-3\" aria-label=\"Queue filter\">
        ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["filters"]) || array_key_exists("filters", $context) ? $context["filters"] : (function () { throw new RuntimeError('Variable "filters" does not exist.', 27, $this->source); })()));
        foreach ($context['_seq'] as $context["label"] => $context["f"]) {
            // line 28
            yield "            <li class=\"nav-item\"><a class=\"nav-link ";
            yield (string) ((($context["f"] == (isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 28, $this->source); })()))) ? ("active") : (""));
            yield "\" ";
            yield (string) ((($context["f"] == (isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 28, $this->source); })()))) ? ("aria-current=\"page\"") : (""));
            yield " href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_index", ["filter" => $context["f"], "kind" => (isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 28, $this->source); })())]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape($context["label"], "html", null, true);
            yield "</a></li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['f'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 30
        yield "    </ul>

    <div class=\"table-responsive\">
        <table class=\"table align-middle moderation-table\">
            <caption class=\"visually-hidden\">";
        // line 34
        yield (string) ((((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 34, $this->source); })()) == "directors")) ? ("Director reviews") : ("Movie reviews"));
        yield ": ";
        yield (string) $this->escaper->escape((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 34, $this->source); })()), "html", null, true);
        yield "</caption>
            <thead><tr><th scope=\"col\">Review</th><th scope=\"col\">";
        // line 35
        yield (string) ((((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 35, $this->source); })()) == "directors")) ? ("Director") : ("Film"));
        yield "</th><th scope=\"col\">Author</th><th scope=\"col\">Rating</th><th scope=\"col\">Status</th><th scope=\"col\" class=\"text-end\">Actions</th></tr></thead>
            <tbody>
            ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["reviews"]) || array_key_exists("reviews", $context) ? $context["reviews"] : (function () { throw new RuntimeError('Variable "reviews" does not exist.', 37, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["review"]) {
            // line 38
            yield "                ";
            if (((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 38, $this->source); })()) == "directors")) {
                // line 39
                yield "                    ";
                $context["link"] = (($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "director", [], "any", false, false, false, 39), "slug", [], "any", false, false, false, 39)]) . "#director-review-") . CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 39));
                // line 40
                yield "                    ";
                $context["subject"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "director", [], "any", false, false, false, 40), "name", [], "any", false, false, false, 40);
                // line 41
                yield "                    ";
                $context["approve_action"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_director_approve", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 41)]);
                // line 42
                yield "                    ";
                $context["approve_token"] = ("approve-director-" . CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 42));
                // line 43
                yield "                ";
            } else {
                // line 44
                yield "                    ";
                $context["link"] = (($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "movie", [], "any", false, false, false, 44), "slug", [], "any", false, false, false, 44)]) . "#review-") . CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 44));
                // line 45
                yield "                    ";
                $context["subject"] = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "movie", [], "any", false, false, false, 45);
                // line 46
                yield "                    ";
                $context["approve_action"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_approve", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 46)]);
                // line 47
                yield "                    ";
                $context["approve_token"] = ("approve-" . CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 47));
                // line 48
                yield "                ";
            }
            // line 49
            yield "                <tr class=\"";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "hidden", [], "any", false, false, false, 49)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("table-warning") : ((((CoreExtension::getAttribute($this->env, $this->source, $context["review"], "reportCount", [], "any", false, false, false, 49) > 0)) ? ("is-reported") : (""))));
            yield "\">
                    <td style=\"max-width: 26rem\">
                        <a href=\"";
            // line 51
            yield (string) $this->escaper->escape((isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 51, $this->source); })()), "html", null, true);
            yield "\" class=\"fw-semibold\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["review"], "headline", [], "any", false, false, false, 51), "html", null, true);
            yield "</a>
                        <div class=\"small text-body-secondary text-truncate\">";
            // line 52
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["review"], "excerpt", [120], "method", false, false, false, 52), "html", null, true);
            yield "</div>
                    </td>
                    <td class=\"small\">";
            // line 54
            yield (string) $this->escaper->escape((isset($context["subject"]) || array_key_exists("subject", $context) ? $context["subject"] : (function () { throw new RuntimeError('Variable "subject" does not exist.', 54, $this->source); })()), "html", null, true);
            yield "</td>
                    <td class=\"small\"><a href=\"";
            // line 55
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_member_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "author", [], "any", false, false, false, 55), "id", [], "any", false, false, false, 55)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "author", [], "any", false, false, false, 55), "displayName", [], "any", false, false, false, 55), "html", null, true);
            yield "</a></td>
                    <td>";
            // line 56
            yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["review"], "rating", [], "any", false, false, false, 56), ["size" => "sm"]);
            yield "</td>
                    <td class=\"small\">
                        ";
            // line 58
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "hidden", [], "any", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 59
                yield "                            <span class=\"status status--hidden\">Hidden</span> ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["review"], "moderationNote", [], "any", false, false, false, 59), "html", null, true);
                yield "
                        ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 60
$context["review"], "reportCount", [], "any", false, false, false, 60) > 0)) {
                // line 61
                yield "                            <span class=\"status status--reported\">Reported &times;";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["review"], "reportCount", [], "any", false, false, false, 61), "html", null, true);
                yield "</span>
                            ";
                // line 62
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((((CoreExtension::getAttribute($this->env, $this->source, ($context["reasons"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 62), [], "array", true, true, false, 62) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reasons"]) || array_key_exists("reasons", $context) ? $context["reasons"] : (function () { throw new RuntimeError('Variable "reasons" does not exist.', 62, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 62), [], "array", false, false, false, 62)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reasons"]) || array_key_exists("reasons", $context) ? $context["reasons"] : (function () { throw new RuntimeError('Variable "reasons" does not exist.', 62, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 62), [], "array", false, false, false, 62)) : ([])));
                foreach ($context['_seq'] as $context["label"] => $context["n"]) {
                    yield "<div>";
                    yield (string) $this->escaper->escape($context["label"], "html", null, true);
                    yield (string) ((($context["n"] > 1)) ? ($this->escaper->escape(((" (" . $context["n"]) . ")"), "html", null, true)) : (""));
                    yield "</div>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['label'], $context['n'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 63
                yield "                        ";
            } elseif ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "approved", [], "any", false, false, false, 63)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 64
                yield "                            <span class=\"status status--approved\">✓ Marked OK</span> <span class=\"text-body-secondary\">";
                yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["review"], "approvedAt", [], "any", false, false, false, 64), "j M"), "html", null, true);
                yield "</span>
                        ";
            } else {
                // line 66
                yield "                            <span class=\"status status--pending\">Needs review</span>
                        ";
            }
            // line 68
            yield "                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex flex-wrap justify-content-end gap-1\">
                            ";
            // line 71
            if (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "hidden", [], "any", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp) &&  !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["review"], "approved", [], "any", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                // line 72
                yield "                                <form method=\"post\" action=\"";
                yield (string) $this->escaper->escape((isset($context["approve_action"]) || array_key_exists("approve_action", $context) ? $context["approve_action"] : (function () { throw new RuntimeError('Variable "approve_action" does not exist.', 72, $this->source); })()), "html", null, true);
                yield "\">
                                    <input type=\"hidden\" name=\"_token\" value=\"";
                // line 73
                yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken((isset($context["approve_token"]) || array_key_exists("approve_token", $context) ? $context["approve_token"] : (function () { throw new RuntimeError('Variable "approve_token" does not exist.', 73, $this->source); })())), "html", null, true);
                yield "\">
                                    <input type=\"hidden\" name=\"redirect\" value=\"";
                // line 74
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 74, $this->source); })()), "request", [], "any", false, false, false, 74), "requestUri", [], "any", false, false, false, 74), "html", null, true);
                yield "\">
                                    <button type=\"submit\" class=\"btn btn-sm btn-success text-nowrap\">Mark as OK</button>
                                </form>
                            ";
            }
            // line 78
            yield "                            ";
            if (((isset($context["kind"]) || array_key_exists("kind", $context) ? $context["kind"] : (function () { throw new RuntimeError('Variable "kind" does not exist.', 78, $this->source); })()) == "directors")) {
                // line 79
                yield "                                ";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "moderation/_visibility_form.html.twig", ["review" => $context["review"], "action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_director_visibility", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 79)]), "token_id" => ("moderate-director-" . CoreExtension::getAttribute($this->env, $this->source, $context["review"], "id", [], "any", false, false, false, 79))]);
                yield "
                            ";
            } else {
                // line 81
                yield "                                ";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "moderation/_visibility_form.html.twig", ["review" => $context["review"]]);
                yield "
                            ";
            }
            // line 83
            yield "                        </div>
                    </td>
                </tr>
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
        // line 86
        if (!$context['_iterated']) {
            // line 87
            yield "                <tr><td colspan=\"6\" class=\"text-body-secondary\">";
            yield (string) ((((isset($context["filter"]) || array_key_exists("filter", $context) ? $context["filter"] : (function () { throw new RuntimeError('Variable "filter" does not exist.', 87, $this->source); })()) == "queue")) ? ("The queue is empty. Nice work.") : ("Nothing to show."));
            yield "</td></tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['review'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 89
        yield "            </tbody>
        </table>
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
        return "moderation/index.html.twig";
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
        return array (  390 => 89,  380 => 87,  378 => 86,  363 => 83,  357 => 81,  351 => 79,  348 => 78,  341 => 74,  337 => 73,  332 => 72,  330 => 71,  325 => 68,  321 => 66,  315 => 64,  312 => 63,  299 => 62,  294 => 61,  292 => 60,  287 => 59,  285 => 58,  280 => 56,  274 => 55,  270 => 54,  265 => 52,  259 => 51,  253 => 49,  250 => 48,  247 => 47,  244 => 46,  241 => 45,  238 => 44,  235 => 43,  232 => 42,  229 => 41,  226 => 40,  223 => 39,  220 => 38,  202 => 37,  197 => 35,  191 => 34,  185 => 30,  169 => 28,  165 => 27,  160 => 24,  151 => 21,  144 => 20,  138 => 19,  134 => 18,  126 => 17,  123 => 16,  119 => 15,  112 => 11,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Moderation{% endblock %}

{% block body %}
    <div class=\"results-bar mb-3\">
        <div>
            <h1 class=\"h3 mb-0\">Moderation</h1>
            <p class=\"small text-body-secondary mb-0\">Reviews are live as soon as they are posted. Mark the fine ones as OK to clear them from the queue; a new report sends a review straight back here.</p>
        </div>
        <nav aria-label=\"Moderation pages\">{{ knp_pagination_render(reviews) }}</nav>
    </div>

    <ul class=\"nav nav-tabs mb-3\">
        {% for k, label in {movies: \x27Movie reviews\x27, directors: \x27Director reviews\x27} %}
            <li class=\"nav-item\">
                <a class=\"nav-link {{ kind == k ? \x27active\x27 }}\" {{ kind == k ? \x27aria-current=\"page\"\x27 }} href=\"{{ path(\x27app_moderation_index\x27, {filter: filter, kind: k}) }}\">
                    {{ label }}
                    {% if counts[k].queue %}<span class=\"badge text-bg-secondary ms-1\">{{ counts[k].queue }}<span class=\"visually-hidden\"> waiting</span></span>{% endif %}
                    {% if counts[k].reported %}<span class=\"badge text-bg-danger ms-1\">{{ counts[k].reported }}<span class=\"visually-hidden\"> reported</span></span>{% endif %}
                </a>
            </li>
        {% endfor %}
    </ul>

    <ul class=\"nav nav-pills small mb-3\" aria-label=\"Queue filter\">
        {% for label, f in filters %}
            <li class=\"nav-item\"><a class=\"nav-link {{ f == filter ? \x27active\x27 }}\" {{ f == filter ? \x27aria-current=\"page\"\x27 }} href=\"{{ path(\x27app_moderation_index\x27, {filter: f, kind: kind}) }}\">{{ label }}</a></li>
        {% endfor %}
    </ul>

    <div class=\"table-responsive\">
        <table class=\"table align-middle moderation-table\">
            <caption class=\"visually-hidden\">{{ kind == \x27directors\x27 ? \x27Director reviews\x27 : \x27Movie reviews\x27 }}: {{ filter }}</caption>
            <thead><tr><th scope=\"col\">Review</th><th scope=\"col\">{{ kind == \x27directors\x27 ? \x27Director\x27 : \x27Film\x27 }}</th><th scope=\"col\">Author</th><th scope=\"col\">Rating</th><th scope=\"col\">Status</th><th scope=\"col\" class=\"text-end\">Actions</th></tr></thead>
            <tbody>
            {% for review in reviews %}
                {% if kind == \x27directors\x27 %}
                    {% set link = path(\x27app_director_show\x27, {slug: review.director.slug}) ~ \x27#director-review-\x27 ~ review.id %}
                    {% set subject = review.director.name %}
                    {% set approve_action = path(\x27app_moderation_director_approve\x27, {id: review.id}) %}
                    {% set approve_token = \x27approve-director-\x27 ~ review.id %}
                {% else %}
                    {% set link = path(\x27app_movie_show\x27, {slug: review.movie.slug}) ~ \x27#review-\x27 ~ review.id %}
                    {% set subject = review.movie %}
                    {% set approve_action = path(\x27app_moderation_approve\x27, {id: review.id}) %}
                    {% set approve_token = \x27approve-\x27 ~ review.id %}
                {% endif %}
                <tr class=\"{{ review.hidden ? \x27table-warning\x27 : (review.reportCount > 0 ? \x27is-reported\x27) }}\">
                    <td style=\"max-width: 26rem\">
                        <a href=\"{{ link }}\" class=\"fw-semibold\">{{ review.headline }}</a>
                        <div class=\"small text-body-secondary text-truncate\">{{ review.excerpt(120) }}</div>
                    </td>
                    <td class=\"small\">{{ subject }}</td>
                    <td class=\"small\"><a href=\"{{ path(\x27app_member_show\x27, {id: review.author.id}) }}\">{{ review.author.displayName }}</a></td>
                    <td>{{ awd_rating_stars(review.rating, {size: \x27sm\x27}) }}</td>
                    <td class=\"small\">
                        {% if review.hidden %}
                            <span class=\"status status--hidden\">Hidden</span> {{ review.moderationNote }}
                        {% elseif review.reportCount > 0 %}
                            <span class=\"status status--reported\">Reported &times;{{ review.reportCount }}</span>
                            {% for label, n in reasons[review.id] ?? {} %}<div>{{ label }}{{ n > 1 ? \x27 (\x27 ~ n ~ \x27)\x27 }}</div>{% endfor %}
                        {% elseif review.approved %}
                            <span class=\"status status--approved\">✓ Marked OK</span> <span class=\"text-body-secondary\">{{ review.approvedAt|date(\x27j M\x27) }}</span>
                        {% else %}
                            <span class=\"status status--pending\">Needs review</span>
                        {% endif %}
                    </td>
                    <td class=\"text-end\">
                        <div class=\"d-inline-flex flex-wrap justify-content-end gap-1\">
                            {% if not review.hidden and not review.approved %}
                                <form method=\"post\" action=\"{{ approve_action }}\">
                                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(approve_token) }}\">
                                    <input type=\"hidden\" name=\"redirect\" value=\"{{ app.request.requestUri }}\">
                                    <button type=\"submit\" class=\"btn btn-sm btn-success text-nowrap\">Mark as OK</button>
                                </form>
                            {% endif %}
                            {% if kind == \x27directors\x27 %}
                                {{ include(\x27moderation/_visibility_form.html.twig\x27, {review: review, action: path(\x27app_moderation_director_visibility\x27, {id: review.id}), token_id: \x27moderate-director-\x27 ~ review.id}) }}
                            {% else %}
                                {{ include(\x27moderation/_visibility_form.html.twig\x27, {review: review}) }}
                            {% endif %}
                        </div>
                    </td>
                </tr>
            {% else %}
                <tr><td colspan=\"6\" class=\"text-body-secondary\">{{ filter == \x27queue\x27 ? \x27The queue is empty. Nice work.\x27 : \x27Nothing to show.\x27 }}</td></tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
{% endblock %}
", "moderation/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\moderation\\index.html.twig");
    }
}
