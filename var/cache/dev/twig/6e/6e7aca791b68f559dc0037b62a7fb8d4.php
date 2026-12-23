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

/* admin/users/index.html.twig */
class __TwigTemplate_f44bd86d7471481b36d49a421f1befe3 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/users/index.html.twig"));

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

        yield "Manage users";
        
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
        yield "    <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
        <h1 class=\"h3 mb-0\">Users</h1>
        <form method=\"get\" class=\"d-flex gap-2\" role=\"search\">
            <label for=\"user-q\" class=\"visually-hidden\">Search users</label>
            <input id=\"user-q\" type=\"search\" name=\"q\" value=\"";
        // line 10
        yield (string) $this->escaper->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 10, $this->source); })()), "html", null, true);
        yield "\" class=\"form-control form-control-sm\" placeholder=\"Email or name\">
            <button class=\"btn btn-sm btn-outline-secondary\">Search</button>
        </form>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table align-middle\">
            <caption class=\"visually-hidden\">Registered users</caption>
            <thead><tr><th scope=\"col\">Member</th><th scope=\"col\">Email</th><th scope=\"col\">Role</th><th scope=\"col\">Reviews</th><th scope=\"col\">Joined</th><th scope=\"col\">Status</th><th></th></tr></thead>
            <tbody>
            ";
        // line 20
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 20, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["member"]) {
            // line 21
            yield "                <tr>
                    <td class=\"d-flex align-items-center gap-2\">";
            // line 22
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_avatar.html.twig", ["user" => $context["member"], "size" => 32]);
            yield "
                        <a href=\"";
            // line 23
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_member_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["member"], "id", [], "any", false, false, false, 23)]), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["member"], "displayName", [], "any", false, false, false, 23), "html", null, true);
            yield "</a></td>
                    <td class=\"small\">";
            // line 24
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["member"], "email", [], "any", false, false, false, 24), "html", null, true);
            yield "</td>
                    <td>
                        ";
            // line 26
            $context["role"] = CoreExtension::getAttribute($this->env, $this->source, $context["member"], "primaryRole", [], "any", false, false, false, 26);
            // line 27
            yield "                        <span class=\"badge ";
            yield (string) ((((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 27, $this->source); })()) == "ROLE_ADMIN")) ? ("text-bg-danger") : (((((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 27, $this->source); })()) == "ROLE_MODERATOR")) ? ("text-bg-warning") : ("text-bg-secondary"))));
            yield "\">
                            ";
            // line 28
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), Twig\Extension\CoreExtension::lower($this->env->getCharset(), Twig\Extension\CoreExtension::replace((isset($context["role"]) || array_key_exists("role", $context) ? $context["role"] : (function () { throw new RuntimeError('Variable "role" does not exist.', 28, $this->source); })()), ["ROLE_" => ""]))), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td>";
            // line 31
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["member"], "reviews", [], "any", false, false, false, 31)), "html", null, true);
            yield "</td>
                    <td class=\"small\">";
            // line 32
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["member"], "createdAt", [], "any", false, false, false, 32), "j M Y"), "html", null, true);
            yield "</td>
                    <td>
                        ";
            // line 34
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["member"], "banned", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<span class=\"badge text-bg-dark\">Suspended</span>
                        ";
            } else {
                // line 35
                yield "<span class=\"badge text-bg-success\">Active</span>";
            }
            // line 36
            yield "                    </td>
                    <td class=\"text-end\"><a href=\"";
            // line 37
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["member"], "id", [], "any", false, false, false, 37)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-secondary\">Manage</a></td>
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
        // line 39
        if (!$context['_iterated']) {
            // line 40
            yield "                <tr><td colspan=\"7\" class=\"text-body-secondary\">No users found.</td></tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['member'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 42
        yield "            </tbody>
        </table>
    </div>
    <nav class=\"d-flex justify-content-center\" aria-label=\"Pages\">";
        // line 45
        yield (string) $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["users"]) || array_key_exists("users", $context) ? $context["users"] : (function () { throw new RuntimeError('Variable "users" does not exist.', 45, $this->source); })()));
        yield "</nav>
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
        return "admin/users/index.html.twig";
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
        return array (  223 => 45,  218 => 42,  210 => 40,  208 => 39,  193 => 37,  190 => 36,  187 => 35,  182 => 34,  177 => 32,  173 => 31,  167 => 28,  162 => 27,  160 => 26,  155 => 24,  149 => 23,  145 => 22,  142 => 21,  124 => 20,  111 => 10,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Manage users{% endblock %}

{% block body %}
    <div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\">
        <h1 class=\"h3 mb-0\">Users</h1>
        <form method=\"get\" class=\"d-flex gap-2\" role=\"search\">
            <label for=\"user-q\" class=\"visually-hidden\">Search users</label>
            <input id=\"user-q\" type=\"search\" name=\"q\" value=\"{{ search }}\" class=\"form-control form-control-sm\" placeholder=\"Email or name\">
            <button class=\"btn btn-sm btn-outline-secondary\">Search</button>
        </form>
    </div>

    <div class=\"table-responsive\">
        <table class=\"table align-middle\">
            <caption class=\"visually-hidden\">Registered users</caption>
            <thead><tr><th scope=\"col\">Member</th><th scope=\"col\">Email</th><th scope=\"col\">Role</th><th scope=\"col\">Reviews</th><th scope=\"col\">Joined</th><th scope=\"col\">Status</th><th></th></tr></thead>
            <tbody>
            {% for member in users %}
                <tr>
                    <td class=\"d-flex align-items-center gap-2\">{{ include(\x27_partials/_avatar.html.twig\x27, {user: member, size: 32}) }}
                        <a href=\"{{ path(\x27app_member_show\x27, {id: member.id}) }}\">{{ member.displayName }}</a></td>
                    <td class=\"small\">{{ member.email }}</td>
                    <td>
                        {% set role = member.primaryRole %}
                        <span class=\"badge {{ role == \x27ROLE_ADMIN\x27 ? \x27text-bg-danger\x27 : (role == \x27ROLE_MODERATOR\x27 ? \x27text-bg-warning\x27 : \x27text-bg-secondary\x27) }}\">
                            {{ role|replace({\x27ROLE_\x27: \x27\x27})|lower|capitalize }}
                        </span>
                    </td>
                    <td>{{ member.reviews|length }}</td>
                    <td class=\"small\">{{ member.createdAt|date(\x27j M Y\x27) }}</td>
                    <td>
                        {% if member.banned %}<span class=\"badge text-bg-dark\">Suspended</span>
                        {% else %}<span class=\"badge text-bg-success\">Active</span>{% endif %}
                    </td>
                    <td class=\"text-end\"><a href=\"{{ path(\x27app_admin_user_edit\x27, {id: member.id}) }}\" class=\"btn btn-sm btn-outline-secondary\">Manage</a></td>
                </tr>
            {% else %}
                <tr><td colspan=\"7\" class=\"text-body-secondary\">No users found.</td></tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
    <nav class=\"d-flex justify-content-center\" aria-label=\"Pages\">{{ knp_pagination_render(users) }}</nav>
{% endblock %}
", "admin/users/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\admin\\users\\index.html.twig");
    }
}
