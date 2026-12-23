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

/* _partials/_avatar.html.twig */
class __TwigTemplate_d73878539da48a77ee367d7ce2ce4753 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_avatar.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "_partials/_avatar.html.twig"));

        // line 2
        $context["size"] = ((array_key_exists("size", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 2, $this->source); })()), 40)) : (40));
        // line 3
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 3, $this->source); })()), "avatarFilename", [], "any", false, false, false, 3)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 4
            yield "    <img src=\"";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 4, $this->source); })()), "avatarFilename", [], "any", false, false, false, 4)), "html", null, true);
            yield "\" alt=\"\" class=\"avatar\" style=\"--size: ";
            yield (string) $this->escaper->escape((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 4, $this->source); })()), "html", null, true);
            yield "px\" width=\"";
            yield (string) $this->escaper->escape((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 4, $this->source); })()), "html", null, true);
            yield "\" height=\"";
            yield (string) $this->escaper->escape((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 4, $this->source); })()), "html", null, true);
            yield "\" loading=\"lazy\">
";
        } else {
            // line 6
            yield "    <span class=\"avatar avatar--initials\" aria-hidden=\"true\"
          style=\"--size: ";
            // line 7
            yield (string) $this->escaper->escape((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 7, $this->source); })()), "html", null, true);
            yield "px; --hue: ";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->hue(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 7, $this->source); })()), "displayName", [], "any", false, false, false, 7)), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->initials(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 7, $this->source); })()), "displayName", [], "any", false, false, false, 7)), "html", null, true);
            yield "</span>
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
        return "_partials/_avatar.html.twig";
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
        return array (  72 => 7,  69 => 6,  57 => 4,  55 => 3,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Avatar image, or a coloured circle with the member\x27s initials. Params: user, size (px, default 40) #}
{% set size = size|default(40) %}
{% if user.avatarFilename %}
    <img src=\"{{ upload_url(user.avatarFilename) }}\" alt=\"\" class=\"avatar\" style=\"--size: {{ size }}px\" width=\"{{ size }}\" height=\"{{ size }}\" loading=\"lazy\">
{% else %}
    <span class=\"avatar avatar--initials\" aria-hidden=\"true\"
          style=\"--size: {{ size }}px; --hue: {{ user.displayName|hue }}\">{{ user.displayName|initials }}</span>
{% endif %}
", "_partials/_avatar.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\_partials\\_avatar.html.twig");
    }
}
