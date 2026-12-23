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

/* profile/edit.html.twig */
class __TwigTemplate_6ba2937d50b7f4d23f07f1db87f15575 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/edit.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/edit.html.twig"));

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

        yield "Edit profile";
        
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
        yield "    <div class=\"row justify-content-center\"><div class=\"col-lg-8\">
        <h1 class=\"h3 mb-3\">Edit profile</h1>
        ";
        // line 8
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate", "data-controller" => "image-preview"]]);
        yield "
            <div class=\"row g-4\">
                <div class=\"col-sm-3 text-center\">
                    <div class=\"mb-2\">
                        ";
        // line 12
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "user", [], "any", false, false, false, 12), "avatarFilename", [], "any", false, false, false, 12)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 13
            yield "                            <img src=\"";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 13, $this->source); })()), "user", [], "any", false, false, false, 13), "avatarFilename", [], "any", false, false, false, 13)), "html", null, true);
            yield "\" alt=\"Current picture\" class=\"avatar avatar--xl\" data-image-preview-target=\"output\">
                        ";
        } else {
            // line 15
            yield "                            <img alt=\"Preview\" class=\"avatar avatar--xl d-none\" data-image-preview-target=\"output\">
                            ";
            // line 16
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "user", [], "any", false, false, false, 16), "size" => 120]);
            yield "
                        ";
        }
        // line 18
        yield "                    </div>
                </div>
                <div class=\"col-sm-9\">
                    ";
        // line 21
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "displayName", [], "any", false, false, false, 21), 'row');
        yield "
                    ";
        // line 22
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "bio", [], "any", false, false, false, 22), 'row');
        yield "
                    ";
        // line 23
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 23, $this->source); })()), "avatarFile", [], "any", false, false, false, 23), 'row');
        yield "
                    ";
        // line 24
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 24, $this->source); })()), "user", [], "any", false, false, false, 24), "avatarFilename", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), "removeAvatar", [], "any", false, false, false, 24), 'row');
        } else {
            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), "removeAvatar", [], "any", false, false, false, 24), "setRendered", [], "method", false, false, false, 24);
        }
        // line 25
        yield "                    <div class=\"d-flex gap-2\">
                        <button type=\"submit\" class=\"btn btn-warning\">Save profile</button>
                        <a href=\"";
        // line 27
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile");
        yield "\" class=\"btn btn-outline-secondary\">Cancel</a>
                    </div>
                </div>
            </div>
        ";
        // line 31
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), 'form_end');
        yield "

        ";
        // line 34
        yield "        <section id=\"delete-account\" class=\"danger-zone mt-5\" aria-labelledby=\"delete-heading\">
            <h2 id=\"delete-heading\" class=\"h5\">Delete account</h2>
            <p class=\"mb-2\"><strong>This is permanent and cannot be undone.</strong> We will delete your account and everything linked to it:</p>
            <ul class=\"small mb-3\">
                <li>all your film reviews and director reviews (film ratings are recalculated without them)</li>
                <li>your reactions, reports, watched list, profile picture and bio</li>
                <li>your sign-in details; you will be logged out straight away</li>
            </ul>
            <p class=\"small text-body-secondary\">Films you added stay on ";
        // line 42
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 42, $this->source); })()), "html", null, true);
        yield " for others to review, without your name.</p>
            <form method=\"post\" action=\"";
        // line 43
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile_delete");
        yield "\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 44
        yield (string) $this->escaper->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("delete-account"), "html", null, true);
        yield "\">
                <label for=\"delete-confirm\" class=\"form-label\">Type <strong>delete</strong> to confirm</label>
                <div class=\"d-flex flex-wrap gap-2\">
                    <input id=\"delete-confirm\" name=\"confirm\" type=\"text\" class=\"form-control\" autocomplete=\"off\" spellcheck=\"false\" required style=\"max-width: 14rem\">
                    <button type=\"submit\" class=\"btn btn-danger\">Permanently delete my account</button>
                </div>
            </form>
        </section>
    </div></div>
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
        return "profile/edit.html.twig";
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
        return array (  189 => 44,  185 => 43,  181 => 42,  171 => 34,  166 => 31,  159 => 27,  155 => 25,  149 => 24,  145 => 23,  141 => 22,  137 => 21,  132 => 18,  127 => 16,  124 => 15,  118 => 13,  116 => 12,  109 => 8,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Edit profile{% endblock %}

{% block body %}
    <div class=\"row justify-content-center\"><div class=\"col-lg-8\">
        <h1 class=\"h3 mb-3\">Edit profile</h1>
        {{ form_start(form, {attr: {novalidate: \x27novalidate\x27, \x27data-controller\x27: \x27image-preview\x27}}) }}
            <div class=\"row g-4\">
                <div class=\"col-sm-3 text-center\">
                    <div class=\"mb-2\">
                        {% if app.user.avatarFilename %}
                            <img src=\"{{ upload_url(app.user.avatarFilename) }}\" alt=\"Current picture\" class=\"avatar avatar--xl\" data-image-preview-target=\"output\">
                        {% else %}
                            <img alt=\"Preview\" class=\"avatar avatar--xl d-none\" data-image-preview-target=\"output\">
                            {{ include(\x27_partials/_avatar.html.twig\x27, {user: app.user, size: 120}) }}
                        {% endif %}
                    </div>
                </div>
                <div class=\"col-sm-9\">
                    {{ form_row(form.displayName) }}
                    {{ form_row(form.bio) }}
                    {{ form_row(form.avatarFile) }}
                    {% if app.user.avatarFilename %}{{ form_row(form.removeAvatar) }}{% else %}{% do form.removeAvatar.setRendered() %}{% endif %}
                    <div class=\"d-flex gap-2\">
                        <button type=\"submit\" class=\"btn btn-warning\">Save profile</button>
                        <a href=\"{{ path(\x27app_profile\x27) }}\" class=\"btn btn-outline-secondary\">Cancel</a>
                    </div>
                </div>
            </div>
        {{ form_end(form) }}

        {# Danger zone: permanent deletion, confirmed by typing the word \"delete\". #}
        <section id=\"delete-account\" class=\"danger-zone mt-5\" aria-labelledby=\"delete-heading\">
            <h2 id=\"delete-heading\" class=\"h5\">Delete account</h2>
            <p class=\"mb-2\"><strong>This is permanent and cannot be undone.</strong> We will delete your account and everything linked to it:</p>
            <ul class=\"small mb-3\">
                <li>all your film reviews and director reviews (film ratings are recalculated without them)</li>
                <li>your reactions, reports, watched list, profile picture and bio</li>
                <li>your sign-in details; you will be logged out straight away</li>
            </ul>
            <p class=\"small text-body-secondary\">Films you added stay on {{ site_name }} for others to review, without your name.</p>
            <form method=\"post\" action=\"{{ path(\x27app_profile_delete\x27) }}\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token(\x27delete-account\x27) }}\">
                <label for=\"delete-confirm\" class=\"form-label\">Type <strong>delete</strong> to confirm</label>
                <div class=\"d-flex flex-wrap gap-2\">
                    <input id=\"delete-confirm\" name=\"confirm\" type=\"text\" class=\"form-control\" autocomplete=\"off\" spellcheck=\"false\" required style=\"max-width: 14rem\">
                    <button type=\"submit\" class=\"btn btn-danger\">Permanently delete my account</button>
                </div>
            </form>
        </section>
    </div></div>
{% endblock %}
", "profile/edit.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\profile\\edit.html.twig");
    }
}
