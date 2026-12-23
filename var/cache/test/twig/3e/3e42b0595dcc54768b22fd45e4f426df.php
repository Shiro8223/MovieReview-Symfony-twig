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

/* director/_director_review_card.html.twig */
class __TwigTemplate_382c9d2fedeadc39fe5d4766c2924e3e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/_director_review_card.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "director/_director_review_card.html.twig"));

        // line 6
        $context["show_director"] = ((array_key_exists("show_director", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["show_director"]) || array_key_exists("show_director", $context) ? $context["show_director"] : (function () { throw new RuntimeError('Variable "show_director" does not exist.', 6, $this->source); })()), false)) : (false));
        // line 7
        yield "<article class=\"review-card ";
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 7, $this->source); })()), "hidden", [], "any", false, false, false, 7)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("review-card--hidden") : (""));
        yield "\" id=\"director-review-";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 7, $this->source); })()), "id", [], "any", false, false, false, 7), "html", null, true);
        yield "\">
    <header class=\"d-flex align-items-start gap-3 mb-2\">
        ";
        // line 9
        yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 9, $this->source); })()), "author", [], "any", false, false, false, 9), "size" => 44]);
        yield "
        <div class=\"flex-grow-1\">
            <div class=\"d-flex flex-wrap align-items-center gap-2\">
                ";
        // line 12
        yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 12, $this->source); })()), "rating", [], "any", false, false, false, 12));
        yield "
                <h3 class=\"h6 mb-0\">";
        // line 13
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 13, $this->source); })()), "headline", [], "any", false, false, false, 13), "html", null, true);
        yield "</h3>
            </div>
            <div class=\"small text-body-secondary\">
                by <a href=\"";
        // line 16
        yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_member_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 16, $this->source); })()), "author", [], "any", false, false, false, 16), "id", [], "any", false, false, false, 16)]), "html", null, true);
        yield "\" class=\"link-secondary\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 16, $this->source); })()), "author", [], "any", false, false, false, 16), "displayName", [], "any", false, false, false, 16), "html", null, true);
        yield "</a>
                ";
        // line 17
        if ((($tmp = (isset($context["show_director"]) || array_key_exists("show_director", $context) ? $context["show_director"] : (function () { throw new RuntimeError('Variable "show_director" does not exist.', 17, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 18
            yield "                    on director <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 18, $this->source); })()), "director", [], "any", false, false, false, 18), "slug", [], "any", false, false, false, 18)]), "html", null, true);
            yield "#director-review-";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 18, $this->source); })()), "id", [], "any", false, false, false, 18), "html", null, true);
            yield "\" class=\"fw-semibold\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 18, $this->source); })()), "director", [], "any", false, false, false, 18), "name", [], "any", false, false, false, 18), "html", null, true);
            yield "</a>
                ";
        }
        // line 20
        yield "                &middot; <time datetime=\"";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 20, $this->source); })()), "createdAt", [], "any", false, false, false, 20), "c"), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 20, $this->source); })()), "createdAt", [], "any", false, false, false, 20), "j M Y"), "html", null, true);
        yield "</time>
                ";
        // line 21
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 21, $this->source); })()), "updatedAt", [], "any", false, false, false, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span title=\"Edited ";
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 21, $this->source); })()), "updatedAt", [], "any", false, false, false, 21), "j M Y H:i"), "html", null, true);
            yield "\">(edited)</span>";
        }
        // line 22
        yield "            </div>
        </div>
    </header>

    ";
        // line 26
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 26, $this->source); })()), "hidden", [], "any", false, false, false, 26)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "        <div class=\"alert alert-warning py-2 small mb-2\" role=\"note\">
            <strong>Hidden by a moderator.</strong> ";
            // line 28
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 28, $this->source); })()), "moderationNote", [], "any", false, false, false, 28), "html", null, true);
            yield "
            Only you and the moderators can see this review; it does not count towards the director\x27s rating.
        </div>
    ";
        }
        // line 32
        yield "
    <div class=\"review-card__body\">";
        // line 33
        yield (string) Twig\Extension\CoreExtension::nl2br($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 33, $this->source); })()), "body", [], "any", false, false, false, 33), "html", null, true));
        yield "</div>

    <footer class=\"d-flex flex-wrap align-items-center gap-2 mt-3\">
        ";
        // line 36
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 36, $this->source); })()), "standoutFilm", [], "any", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "            <span class=\"standout-film text-body-secondary\">Stand-out film:
                <a href=\"";
            // line 38
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 38, $this->source); })()), "standoutFilm", [], "any", false, false, false, 38), "slug", [], "any", false, false, false, 38)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 38, $this->source); })()), "standoutFilm", [], "any", false, false, false, 38), "html", null, true);
            yield "</a></span>
        ";
        }
        // line 40
        yield "        ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_REPORT", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 40, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 41
            yield "            ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_report_form.html.twig", ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_report", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41)]), "token_id" => ("report-director-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41)), "reported" => (((CoreExtension::getAttribute($this->env, $this->source, (((array_key_exists("reported_ids", $context) &&  !(null === $context["reported_ids"]))) ? ($context["reported_ids"]) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41), [], "array", true, true, false, 41) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (((array_key_exists("reported_ids", $context) &&  !(null === $context["reported_ids"]))) ? ($context["reported_ids"]) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41), [], "array", false, false, false, 41)))) ? (CoreExtension::getAttribute($this->env, $this->source, (((array_key_exists("reported_ids", $context) &&  !(null === $context["reported_ids"]))) ? ($context["reported_ids"]) : ([])), CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41), [], "array", false, false, false, 41)) : (false)), "form_id" => ("report-director-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 41, $this->source); })()), "id", [], "any", false, false, false, 41))]);
            yield "
        ";
        }
        // line 43
        yield "        <div class=\"ms-auto d-flex gap-2\">
            ";
        // line 44
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_EDIT", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 44, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "                <a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 45, $this->source); })()), "id", [], "any", false, false, false, 45)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-secondary\">Edit</a>
            ";
        }
        // line 47
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_DELETE", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 47, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 48
            yield "                <form method=\"post\" action=\"";
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_review_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 48, $this->source); })()), "id", [], "any", false, false, false, 48)]), "html", null, true);
            yield "\" class=\"d-inline\"
                      data-controller=\"confirm\" data-confirm-title-value=\"Delete this director review?\" data-confirm-message-value=\"It will be removed permanently. This cannot be undone.\" data-confirm-button-value=\"Delete review\" data-action=\"confirm#ask\">
                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 50
            yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete-director-review-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50))), "html", null, true);
            yield "\">
                    <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">Delete</button>
                </form>
            ";
        }
        // line 54
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("REVIEW_MODERATE", (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 54, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 55
            yield "                ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "moderation/_visibility_form.html.twig", ["review" => (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 55, $this->source); })()), "action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_moderation_director_visibility", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 55, $this->source); })()), "id", [], "any", false, false, false, 55)]), "token_id" => ("moderate-director-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["review"]) || array_key_exists("review", $context) ? $context["review"] : (function () { throw new RuntimeError('Variable "review" does not exist.', 55, $this->source); })()), "id", [], "any", false, false, false, 55))]);
            yield "
            ";
        }
        // line 57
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
        return "director/_director_review_card.html.twig";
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
        return array (  194 => 57,  188 => 55,  185 => 54,  178 => 50,  172 => 48,  169 => 47,  163 => 45,  161 => 44,  158 => 43,  152 => 41,  149 => 40,  142 => 38,  139 => 37,  137 => 36,  131 => 33,  128 => 32,  121 => 28,  118 => 27,  116 => 26,  110 => 22,  104 => 21,  97 => 20,  87 => 18,  85 => 17,  79 => 16,  73 => 13,  69 => 12,  63 => 9,  55 => 7,  53 => 6,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
    One director review. Params:
      review          DirectorReview entity
      show_director   bool: show which director it is about (profiles, moderation)
#}
{% set show_director = show_director|default(false) %}
<article class=\"review-card {{ review.hidden ? \x27review-card--hidden\x27 }}\" id=\"director-review-{{ review.id }}\">
    <header class=\"d-flex align-items-start gap-3 mb-2\">
        {{ include(\x27_partials/_avatar.html.twig\x27, {user: review.author, size: 44}) }}
        <div class=\"flex-grow-1\">
            <div class=\"d-flex flex-wrap align-items-center gap-2\">
                {{ awd_rating_stars(review.rating) }}
                <h3 class=\"h6 mb-0\">{{ review.headline }}</h3>
            </div>
            <div class=\"small text-body-secondary\">
                by <a href=\"{{ path(\x27app_member_show\x27, {id: review.author.id}) }}\" class=\"link-secondary\">{{ review.author.displayName }}</a>
                {% if show_director %}
                    on director <a href=\"{{ path(\x27app_director_show\x27, {slug: review.director.slug}) }}#director-review-{{ review.id }}\" class=\"fw-semibold\">{{ review.director.name }}</a>
                {% endif %}
                &middot; <time datetime=\"{{ review.createdAt|date(\x27c\x27) }}\">{{ review.createdAt|date(\x27j M Y\x27) }}</time>
                {% if review.updatedAt %}<span title=\"Edited {{ review.updatedAt|date(\x27j M Y H:i\x27) }}\">(edited)</span>{% endif %}
            </div>
        </div>
    </header>

    {% if review.hidden %}
        <div class=\"alert alert-warning py-2 small mb-2\" role=\"note\">
            <strong>Hidden by a moderator.</strong> {{ review.moderationNote }}
            Only you and the moderators can see this review; it does not count towards the director\x27s rating.
        </div>
    {% endif %}

    <div class=\"review-card__body\">{{ review.body|nl2br }}</div>

    <footer class=\"d-flex flex-wrap align-items-center gap-2 mt-3\">
        {% if review.standoutFilm %}
            <span class=\"standout-film text-body-secondary\">Stand-out film:
                <a href=\"{{ path(\x27app_movie_show\x27, {slug: review.standoutFilm.slug}) }}\">{{ review.standoutFilm }}</a></span>
        {% endif %}
        {% if is_granted(\x27REVIEW_REPORT\x27, review) %}
            {{ include(\x27_partials/_report_form.html.twig\x27, {action: path(\x27app_director_review_report\x27, {id: review.id}), token_id: \x27report-director-\x27 ~ review.id, reported: (reported_ids ?? {})[review.id] ?? false, form_id: \x27report-director-\x27 ~ review.id}) }}
        {% endif %}
        <div class=\"ms-auto d-flex gap-2\">
            {% if is_granted(\x27REVIEW_EDIT\x27, review) %}
                <a href=\"{{ path(\x27app_director_review_edit\x27, {id: review.id}) }}\" class=\"btn btn-sm btn-outline-secondary\">Edit</a>
            {% endif %}
            {% if is_granted(\x27REVIEW_DELETE\x27, review) %}
                <form method=\"post\" action=\"{{ path(\x27app_director_review_delete\x27, {id: review.id}) }}\" class=\"d-inline\"
                      data-controller=\"confirm\" data-confirm-title-value=\"Delete this director review?\" data-confirm-message-value=\"It will be removed permanently. This cannot be undone.\" data-confirm-button-value=\"Delete review\" data-action=\"confirm#ask\">
                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-director-review-\x27 ~ review.id) }}\">
                    <button type=\"submit\" class=\"btn btn-sm btn-outline-danger\">Delete</button>
                </form>
            {% endif %}
            {% if is_granted(\x27REVIEW_MODERATE\x27, review) %}
                {{ include(\x27moderation/_visibility_form.html.twig\x27, {review: review, action: path(\x27app_moderation_director_visibility\x27, {id: review.id}), token_id: \x27moderate-director-\x27 ~ review.id}) }}
            {% endif %}
        </div>
    </footer>
</article>
", "director/_director_review_card.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\director\\_director_review_card.html.twig");
    }
}
