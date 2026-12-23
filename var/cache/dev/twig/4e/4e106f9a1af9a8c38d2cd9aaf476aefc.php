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

/* _partials/_review_card.html.twig */
class __TwigTemplate_c9baa1cc55ca45bc65dd99912b614409 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_review_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_review_card.html.twig"));

        // line 7
        $context["show_movie"] = ((array_key_exists("show_movie", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["show_movie"]) || array_key_exists("show_movie", $context) ? $context["show_movie"] : (function () { throw new RuntimeError('Variable "show_movie" does not exist.', 7, $this->source); })()), false)) : (false));
        // line 8
        $context["reaction_counts"] = (((CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "counts", [], "any", true, true, false, 8) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8), [], "array", true, true, false, 8) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "counts", [], "any", true, true, false, 8) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8), [], "array", false, false, false, 8)))) ? (CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "counts", [], "any", true, true, false, 8) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 8, $this->source); })()), "counts", [], "any", false, false, false, 8)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 8, $this->source); })()), "id", [], "any", false, false, false, 8), [], "array", false, false, false, 8)) : (null));
        // line 9
        $context["my_reaction"] = (((CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "mine", [], "any", true, true, false, 9) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 9, $this->source); })()), "id", [], "any", false, false, false, 9), [], "array", true, true, false, 9) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "mine", [], "any", true, true, false, 9) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 9, $this->source); })()), "id", [], "any", false, false, false, 9), [], "array", false, false, false, 9)))) ? (CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "mine", [], "any", true, true, false, 9) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 9, $this->source); })()), "mine", [], "any", false, false, false, 9)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 9, $this->source); })()), "id", [], "any", false, false, false, 9), [], "array", false, false, false, 9)) : (""));
        // line 10
        yield "<article class=\"review-card ";
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 10, $this->source); })()), "hidden", [], "any", false, false, false, 10)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("review-card--hidden") : (""));
        yield "\" id=\"review-";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 10, $this->source); })()), "id", [], "any", false, false, false, 10), "html", null, true);
        yield "\">
    <header class=\"d-flex align-items-start gap-3 mb-2\">
        ";
        // line 12
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 12, $this->source); })()), "author", [], "any", false, false, false, 12), "size" => 44]);
        yield "
        <div class=\"flex-grow-1\">
            <div class=\"d-flex flex-wrap align-items-center gap-2\">
                ";
        // line 15
        yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 15, $this->source); })()), "rating", [], "any", false, false, false, 15));
        yield "
                <h3 class=\"h6 mb-0\">";
        // line 16
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 16, $this->source); })()), "headline", [], "any", false, false, false, 16), "html", null, true);
        yield "</h3>
            </div>
            <div class=\"small text-body-secondary\">
                by <a href=\"";
        // line 19
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_member_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 19, $this->source); })()), "author", [], "any", false, false, false, 19), "id", [], "any", false, false, false, 19)]), "html", null, true);
        yield "\" class=\"link-secondary\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 19, $this->source); })()), "author", [], "any", false, false, false, 19), "displayName", [], "any", false, false, false, 19), "html", null, true);
        yield "</a>
                ";
        // line 20
        if ((($tmp = (isset($context["show_movie"]) || array_key_exists("show_movie", $context) ? $context["show_movie"] : (function () { throw new RuntimeError('Variable "show_movie" does not exist.', 20, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "                    on <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 21, $this->source); })()), "movie", [], "any", false, false, false, 21), "slug", [], "any", false, false, false, 21)]), "html", null, true);
            yield "#review-";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 21, $this->source); })()), "id", [], "any", false, false, false, 21), "html", null, true);
            yield "\" class=\"fw-semibold\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 21, $this->source); })()), "movie", [], "any", false, false, false, 21), "html", null, true);
            yield "</a>
                ";
        }
        // line 23
        yield "                &middot; <time datetime=\"";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 23, $this->source); })()), "createdAt", [], "any", false, false, false, 23), "c"), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 23, $this->source); })()), "createdAt", [], "any", false, false, false, 23), "j M Y"), "html", null, true);
        yield "</time>
                ";
        // line 24
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 24, $this->source); })()), "updatedAt", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span title=\"Edited ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 24, $this->source); })()), "updatedAt", [], "any", false, false, false, 24), "j M Y H:i"), "html", null, true);
            yield "\">(edited)</span>";
        }
        // line 25
        yield "            </div>
        </div>
    </header>

    ";
        // line 29
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 29, $this->source); })()), "hidden", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "        <div class=\"alert alert-warning py-2 small mb-2\" role=\"note\">
            <strong>Hidden by a moderator.</strong> ";
            // line 31
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 31, $this->source); })()), "moderationNote", [], "any", false, false, false, 31), "html", null, true);
            yield "
            Only you and the moderators can see this review; it does not count towards the rating.
        </div>
    ";
        }
        // line 35
        yield "
    ";
        // line 36
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 36, $this->source); })()), "containsSpoilers", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "        <div class=\"spoiler\" data-controller=\"spoiler\">
            <button type=\"button\" class=\"btn btn-sm btn-outline-warning spoiler__toggle\" data-action=\"spoiler#reveal\" data-spoiler-target=\"button\">
                Contains spoilers: click to reveal
            </button>
            <div class=\"review-card__body spoiler__content\" data-spoiler-target=\"content\">";
            // line 41
            yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "body", [], "any", false, false, false, 41), "html", null, true));
            yield "</div>
        </div>
    ";
        } else {
            // line 44
            yield "        <div class=\"review-card__body\">";
            yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 44, $this->source); })()), "body", [], "any", false, false, false, 44), "html", null, true));
            yield "</div>
    ";
        }
        // line 46
        yield "
    <footer class=\"d-flex flex-wrap align-items-center gap-2 mt-3\">
        ";
        // line 48
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_reactions.html.twig", ["review" => (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 48, $this->source); })()), "counts" => (isset($context["reaction_counts"]) || array_key_exists("reaction_counts", $context) ? $context["reaction_counts"] : (function () { throw new RuntimeError('Variable "reaction_counts" does not exist.', 48, $this->source); })()), "mine" => (isset($context["my_reaction"]) || array_key_exists("my_reaction", $context) ? $context["my_reaction"] : (function () { throw new RuntimeError('Variable "my_reaction" does not exist.', 48, $this->source); })())]);
        yield "
        ";
        // line 49
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_REPORT", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 49, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 50
            yield "            ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_report_form.html.twig", ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_report", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50)]), "token_id" => ("report-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50)), "reported" => (((CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "reported", [], "any", true, true, false, 50) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50), [], "array", true, true, false, 50) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "reported", [], "any", true, true, false, 50) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50), [], "array", false, false, false, 50)))) ? (CoreExtension::getAttribute($this->env, $this->source, (((CoreExtension::getAttribute($this->env, $this->source, ($context["reactions"] ?? null), "reported", [], "any", true, true, false, 50) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)))) ? (CoreExtension::getAttribute($this->env, $this->source, (isset($context["reactions"]) || array_key_exists("reactions", $context) ? $context["reactions"] : (function () { throw new RuntimeError('Variable "reactions" does not exist.', 50, $this->source); })()), "reported", [], "any", false, false, false, 50)) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50), [], "array", false, false, false, 50)) : (false)), "form_id" => ("report-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50))]);
            yield "
        ";
        }
        // line 52
        yield "
        <div class=\"ms-auto d-flex gap-2\">
            ";
        // line 54
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_EDIT", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 54, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 55
            yield "                <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 55, $this->source); })()), "id", [], "any", false, false, false, 55)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-secondary\">Edit</a>
            ";
        }
        // line 57
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_DELETE", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 57, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 58
            yield "                <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 58, $this->source); })()), "id", [], "any", false, false, false, 58)]), "html", null, true);
            yield "\" class=\"d-inline\"
                      data-controller=\"confirm\" data-confirm-title-value=\"Delete this review?\" data-confirm-message-value=\"Your review and its reactions will be removed permanently. This cannot be undone.\" data-confirm-button-value=\"Delete review\" data-action=\"confirm#ask\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 60
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-review-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 60, $this->source); })()), "id", [], "any", false, false, false, 60))), "html", null, true);
            yield "\">
                    <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">Delete</button>
                </form>
            ";
        }
        // line 64
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_MODERATE", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 64, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 65
            yield "                ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "moderation/_visibility_form.html.twig", ["review" => (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 65, $this->source); })())]);
            yield "
            ";
        }
        // line 67
        yield "        </div>
    </footer>
</article>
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
        return "_partials/_review_card.html.twig";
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
        return array (  208 => 67,  202 => 65,  199 => 64,  192 => 60,  186 => 58,  183 => 57,  177 => 55,  175 => 54,  171 => 52,  165 => 50,  163 => 49,  159 => 48,  155 => 46,  149 => 44,  143 => 41,  137 => 37,  135 => 36,  132 => 35,  125 => 31,  122 => 30,  120 => 29,  114 => 25,  108 => 24,  101 => 23,  91 => 21,  89 => 20,  83 => 19,  77 => 16,  73 => 15,  67 => 12,  59 => 10,  57 => 9,  55 => 8,  53 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    One review. Params:
      review       Review entity
      show_movie   bool: show which movie it is about (feeds, profiles)
      reactions    {counts: {id: {type: n}}, mine: {id: type}} from ReviewReactionRepository::summaryFor()
#}
{% set show_movie = show_movie|default(false) %}
{% set reaction_counts = (reactions.counts ?? {})[review.id] ?? null %}
{% set my_reaction = (reactions.mine ?? {})[review.id] ?? \x27\x27 %}
<article class=\"review-card {{ review.hidden ? \x27review-card--hidden\x27 }}\" id=\"review-{{ review.id }}\">
    <header class=\"d-flex align-items-start gap-3 mb-2\">
        {{ include(\x27_partials/_avatar.html.twig\x27, {user: review.author, size: 44}) }}
        <div class=\"flex-grow-1\">
            <div class=\"d-flex flex-wrap align-items-center gap-2\">
                {{ awd_rating_stars(review.rating) }}
                <h3 class=\"h6 mb-0\">{{ review.headline }}</h3>
            </div>
            <div class=\"small text-body-secondary\">
                by <a href=\"{{ path(\x27app_member_show\x27, {id: review.author.id}) }}\" class=\"link-secondary\">{{ review.author.displayName }}</a>
                {% if show_movie %}
                    on <a href=\"{{ path(\x27app_movie_show\x27, {slug: review.movie.slug}) }}#review-{{ review.id }}\" class=\"fw-semibold\">{{ review.movie }}</a>
                {% endif %}
                &middot; <time datetime=\"{{ review.createdAt|date(\x27c\x27) }}\">{{ review.createdAt|date(\x27j M Y\x27) }}</time>
                {% if review.updatedAt %}<span title=\"Edited {{ review.updatedAt|date(\x27j M Y H:i\x27) }}\">(edited)</span>{% endif %}
            </div>
        </div>
    </header>

    {% if review.hidden %}
        <div class=\"alert alert-warning py-2 small mb-2\" role=\"note\">
            <strong>Hidden by a moderator.</strong> {{ review.moderationNote }}
            Only you and the moderators can see this review; it does not count towards the rating.
        </div>
    {% endif %}

    {% if review.containsSpoilers %}
        <div class=\"spoiler\" data-controller=\"spoiler\">
            <button type=\"button\" class=\"btn btn-sm btn-outline-warning spoiler__toggle\" data-action=\"spoiler#reveal\" data-spoiler-target=\"button\">
                Contains spoilers: click to reveal
            </button>
            <div class=\"review-card__body spoiler__content\" data-spoiler-target=\"content\">{{ review.body|nl2br }}</div>
        </div>
    {% else %}
        <div class=\"review-card__body\">{{ review.body|nl2br }}</div>
    {% endif %}

    <footer class=\"d-flex flex-wrap align-items-center gap-2 mt-3\">
        {{ include(\x27_partials/_reactions.html.twig\x27, {review: review, counts: reaction_counts, mine: my_reaction}) }}
        {% if is_granted(\x27REVIEW_REPORT\x27, review) %}
            {{ include(\x27_partials/_report_form.html.twig\x27, {action: path(\x27app_review_report\x27, {id: review.id}), token_id: \x27report-\x27 ~ review.id, reported: (reactions.reported ?? {})[review.id] ?? false, form_id: \x27report-\x27 ~ review.id}) }}
        {% endif %}

        <div class=\"ms-auto d-flex gap-2\">
            {% if is_granted(\x27REVIEW_EDIT\x27, review) %}
                <a href=\"{{ path(\x27app_review_edit\x27, {id: review.id}) }}\" class=\"btn btn-sm btn-outline-secondary\">Edit</a>
            {% endif %}
            {% if is_granted(\x27REVIEW_DELETE\x27, review) %}
                <form method=\"post\" action=\"{{ path(\x27app_review_delete\x27, {id: review.id}) }}\" class=\"d-inline\"
                      data-controller=\"confirm\" data-confirm-title-value=\"Delete this review?\" data-confirm-message-value=\"Your review and its reactions will be removed permanently. This cannot be undone.\" data-confirm-button-value=\"Delete review\" data-action=\"confirm#ask\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-review-\x27 ~ review.id) }}\">
                    <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">Delete</button>
                </form>
            {% endif %}
            {% if is_granted(\x27REVIEW_MODERATE\x27, review) %}
                {{ include(\x27moderation/_visibility_form.html.twig\x27, {review: review}) }}
            {% endif %}
        </div>
    </footer>
</article>
", "_partials/_review_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_review_card.html.twig");
    }
}
