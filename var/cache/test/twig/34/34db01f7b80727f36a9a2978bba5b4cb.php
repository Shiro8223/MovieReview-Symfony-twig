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

/* registration/register.html.twig */
class __TwigTemplate_ba7e8d8104c15f2fe735a30833d627dd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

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

        yield "Join";
        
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
        yield "    <div class=\"row justify-content-center\">
        <div class=\"col-md-7 col-lg-6\">
            <div class=\"auth-card\">
                <h1 class=\"h3 mb-1\">Join ";
        // line 9
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 9, $this->source); })()), "html", null, true);
        yield "</h1>
                <p class=\"text-body-secondary\">Free, and it takes 30 seconds. Then review anything you\x27ve watched.</p>
                ";
        // line 11
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 11, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
                    ";
        // line 12
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), "email", [], "any", false, false, false, 12), 'row');
        yield "
                    ";
        // line 13
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), "displayName", [], "any", false, false, false, 13), 'row');
        yield "
                    ";
        // line 15
        yield "                    <div data-controller=\"password-rules\">
                        ";
        // line 16
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 16, $this->source); })()), "plainPassword", [], "any", false, false, false, 16), "first", [], "any", false, false, false, 16), 'row', ["attr" => ["data-password-rules-target" => "input", "data-action" => "input->password-rules#check", "aria-describedby" => (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 19
(isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "plainPassword", [], "any", false, false, false, 19), "first", [], "any", false, false, false, 19), "vars", [], "any", false, false, false, 19), "id", [], "any", false, false, false, 19) . "_help password-rules")]]);
        // line 20
        yield "
                        <ul class=\"pw-rules list-unstyled small\" id=\"password-rules\" aria-label=\"Password requirements\">
                            <li data-password-rules-target=\"rule\" data-test=\"length\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> At least 9 characters<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"letter\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A letter (A to Z)<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"digit\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A number (0 to 9)<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"special\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A special character, such as ! ? # or @<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                        </ul>
                    </div>
                    ";
        // line 28
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "plainPassword", [], "any", false, false, false, 28), "second", [], "any", false, false, false, 28), 'row');
        yield "
                    ";
        // line 29
        yield (string) $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "agreeTerms", [], "any", false, false, false, 29), 'row', ["label" => (("I agree to the <a href=\"" . $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms", ["from" => "register"])) . "\" target=\"_blank\" rel=\"noopener\">Terms and Conditions and Privacy Notice<span class=\"visually-hidden\"> (opens in a new tab)</span></a>, and to write honest reviews"), "label_html" => true]);
        // line 32
        yield "
                    <button type=\"submit\" class=\"btn btn-warning w-100\">Create account</button>
                ";
        // line 34
        yield (string)         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), 'form_end');
        yield "
                <p class=\"mt-3 mb-0 small text-center\">Already a member? <a href=\"";
        // line 35
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">Log in</a></p>
            </div>
        </div>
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
        return "registration/register.html.twig";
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
        return array (  157 => 35,  153 => 34,  149 => 32,  147 => 29,  143 => 28,  133 => 20,  131 => 19,  130 => 16,  127 => 15,  123 => 13,  119 => 12,  115 => 11,  110 => 9,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Join{% endblock %}

{% block body %}
    <div class=\"row justify-content-center\">
        <div class=\"col-md-7 col-lg-6\">
            <div class=\"auth-card\">
                <h1 class=\"h3 mb-1\">Join {{ site_name }}</h1>
                <p class=\"text-body-secondary\">Free, and it takes 30 seconds. Then review anything you\x27ve watched.</p>
                {{ form_start(form, {attr: {novalidate: \x27novalidate\x27}}) }}
                    {{ form_row(form.email) }}
                    {{ form_row(form.displayName) }}
                    {# Live checklist of the password rules (same rules as the server-side constraints). #}
                    <div data-controller=\"password-rules\">
                        {{ form_row(form.plainPassword.first, {attr: {
                            \x27data-password-rules-target\x27: \x27input\x27,
                            \x27data-action\x27: \x27input->password-rules#check\x27,
                            \x27aria-describedby\x27: form.plainPassword.first.vars.id ~ \x27_help password-rules\x27,
                        }}) }}
                        <ul class=\"pw-rules list-unstyled small\" id=\"password-rules\" aria-label=\"Password requirements\">
                            <li data-password-rules-target=\"rule\" data-test=\"length\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> At least 9 characters<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"letter\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A letter (A to Z)<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"digit\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A number (0 to 9)<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                            <li data-password-rules-target=\"rule\" data-test=\"special\"><span class=\"pw-rules__icon\" aria-hidden=\"true\">○</span> A special character, such as ! ? # or @<span class=\"visually-hidden\" data-state> (not met yet)</span></li>
                        </ul>
                    </div>
                    {{ form_row(form.plainPassword.second) }}
                    {{ form_row(form.agreeTerms, {
                        label: \x27I agree to the <a href=\"\x27 ~ path(\x27app_terms\x27, {from: \x27register\x27}) ~ \x27\" target=\"_blank\" rel=\"noopener\">Terms and Conditions and Privacy Notice<span class=\"visually-hidden\"> (opens in a new tab)</span></a>, and to write honest reviews\x27,
                        label_html: true,
                    }) }}
                    <button type=\"submit\" class=\"btn btn-warning w-100\">Create account</button>
                {{ form_end(form) }}
                <p class=\"mt-3 mb-0 small text-center\">Already a member? <a href=\"{{ path(\x27app_login\x27) }}\">Log in</a></p>
            </div>
        </div>
    </div>
{% endblock %}
", "registration/register.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\registration\\register.html.twig");
    }
}
