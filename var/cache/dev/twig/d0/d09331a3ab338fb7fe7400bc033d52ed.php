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

/* legal/terms.html.twig */
class __TwigTemplate_8b5e141b0e4b9f1fbbf9a7814b21381e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "legal/terms.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "legal/terms.html.twig"));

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

        yield "Terms and privacy";
        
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

        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 4, $this->source); })()), "html", null, true);
        yield " terms and conditions and privacy notice.";
        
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
        yield "    <article class=\"legal\" aria-labelledby=\"terms-heading\">
        ";
        // line 8
        if ((($tmp = (isset($context["from_register"]) || array_key_exists("from_register", $context) ? $context["from_register"] : (function () { throw new RuntimeError('Variable "from_register" does not exist.', 8, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "            <p><a class=\"btn btn-warning\" href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\"><span aria-hidden=\"true\">←</span> Back to create your account</a></p>
        ";
        }
        // line 11
        yield "
        <h1 id=\"terms-heading\" class=\"h2\">Terms and conditions &amp; privacy notice</h1>
        <p class=\"text-body-secondary\">Version ";
        // line 13
        yield (string) $this->escaper->escape((isset($context["version"]) || array_key_exists("version", $context) ? $context["version"] : (function () { throw new RuntimeError('Variable "version" does not exist.', 13, $this->source); })()), "html", null, true);
        yield ". This is a placeholder written for a university project. It follows the structure UK GDPR requires, but it is not legal advice and ";
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 13, $this->source); })()), "html", null, true);
        yield " is not a real company.</p>

        <nav aria-label=\"On this page\">
            <ol class=\"small\">
                <li><a href=\"#terms\">Using ";
        // line 17
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 17, $this->source); })()), "html", null, true);
        yield "</a></li>
                <li><a href=\"#content\">Your reviews</a></li>
                <li><a href=\"#privacy\">Your personal data</a></li>
                <li><a href=\"#rights\">Your rights</a></li>
                <li><a href=\"#cookies\">Cookies and storage</a></li>
                <li><a href=\"#contact\">Contact and complaints</a></li>
            </ol>
        </nav>

        <h2 id=\"terms\">1. Using ";
        // line 26
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 26, $this->source); })()), "html", null, true);
        yield "</h2>
        <p>You must be at least 13 to create an account. Keep your password private; you are responsible for activity on your account. We may suspend accounts that post spam, abuse or illegal content.</p>

        <h2 id=\"content\">2. Your reviews</h2>
        <p>You keep the rights to what you write. By posting, you allow us to show it on ";
        // line 30
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 30, $this->source); })()), "html", null, true);
        yield " until you delete it. Reviews must be honest and about the film or director, not attacks on people. Moderators may hide content that breaks these rules; hidden reviews stay visible to you with the reason.</p>

        <h2 id=\"privacy\">3. Your personal data</h2>
        <p><strong>Who we are.</strong> The data controller is the (fictional) ";
        // line 33
        yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 33, $this->source); })()), "html", null, true);
        yield " project team.</p>
        <p><strong>What we collect and why.</strong></p>
        <ul>
            <li>Email address, display name and a hashed password: to run your account (lawful basis: <em>contract</em>, UK GDPR Art. 6(1)(b)).</li>
            <li>Reviews, ratings, reactions, director reviews and an optional avatar and bio: to provide the service you asked for (<em>contract</em>).</li>
            <li>Moderation notes and failed-login counts: to keep the community safe and secure (<em>legitimate interests</em>, Art. 6(1)(f)).</li>
        </ul>
        <p>We do not sell your data, use it for advertising or send it outside the service. We collect no special-category data. <strong>Retention:</strong> account data is kept while your account exists and deleted within 30 days of closing it; anonymous security logs are kept for up to 90 days.</p>

        <h2 id=\"rights\">4. Your rights</h2>
        <p>You can ask to <strong>access</strong>, <strong>correct</strong>, <strong>delete</strong> or <strong>export</strong> your data, and to <strong>restrict</strong> or <strong>object to</strong> how we use it. You can edit your profile and delete your reviews yourself at any time. We answer requests within one month.</p>

        <h2 id=\"cookies\">5. Cookies and storage</h2>
        <p><strong>Essential (always on):</strong> a session cookie that keeps you logged in and protects forms, a \"remember me\" cookie only if you tick that box, and <span class=\"font-mono\">cc_consent</span>, which remembers your cookie choice for 180 days.</p>
        <p><strong>Preferences (only if you choose \"Accept all\"):</strong> your site colour is remembered on this device in local storage. With \"Essential only\" it lasts until you close the browser. Neither is ever sent to us.</p>
        <p>There are no analytics or advertising cookies. You can change your mind at any time:</p>
        <form method=\"post\" action=\"";
        // line 49
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cookie_consent");
        yield "\" class=\"mb-3\">
            <input type=\"hidden\" name=\"redirect\" value=\"";
        // line 50
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_terms");
        yield "#cookies\">
            <button type=\"submit\" name=\"choice\" value=\"reset\" class=\"btn btn-quiet\">Change my cookie choice</button>
        </form>

        <h2 id=\"contact\">6. Contact and complaints</h2>
        <p>Contact the (fictional) data protection lead at <span class=\"font-mono\">privacy@cinecritique.test</span>. If you are unhappy with our answer you can complain to the Information Commissioner\x27s Office (ico.org.uk).</p>

        <p class=\"mt-4\">
            ";
        // line 58
        if ((($tmp = (isset($context["from_register"]) || array_key_exists("from_register", $context) ? $context["from_register"] : (function () { throw new RuntimeError('Variable "from_register" does not exist.', 58, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 59
            yield "                <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\"><span aria-hidden=\"true\">←</span> Back to create your account</a>
            ";
        } else {
            // line 61
            yield "                <a href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
            yield "\"><span aria-hidden=\"true\">←</span> Back to ";
            yield (string) $this->escaper->escape((isset($context["site_name"]) || array_key_exists("site_name", $context) ? $context["site_name"] : (function () { throw new RuntimeError('Variable "site_name" does not exist.', 61, $this->source); })()), "html", null, true);
            yield "</a>
            ";
        }
        // line 63
        yield "        </p>
    </article>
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
        return "legal/terms.html.twig";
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
        return array (  229 => 63,  221 => 61,  215 => 59,  213 => 58,  202 => 50,  198 => 49,  179 => 33,  173 => 30,  166 => 26,  154 => 17,  145 => 13,  141 => 11,  135 => 9,  133 => 8,  130 => 7,  117 => 6,  93 => 4,  70 => 3,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Terms and privacy{% endblock %}
{% block meta_description %}{{ site_name }} terms and conditions and privacy notice.{% endblock %}

{% block body %}
    <article class=\"legal\" aria-labelledby=\"terms-heading\">
        {% if from_register %}
            <p><a class=\"btn btn-warning\" href=\"{{ path(\x27app_register\x27) }}\"><span aria-hidden=\"true\">←</span> Back to create your account</a></p>
        {% endif %}

        <h1 id=\"terms-heading\" class=\"h2\">Terms and conditions &amp; privacy notice</h1>
        <p class=\"text-body-secondary\">Version {{ version }}. This is a placeholder written for a university project. It follows the structure UK GDPR requires, but it is not legal advice and {{ site_name }} is not a real company.</p>

        <nav aria-label=\"On this page\">
            <ol class=\"small\">
                <li><a href=\"#terms\">Using {{ site_name }}</a></li>
                <li><a href=\"#content\">Your reviews</a></li>
                <li><a href=\"#privacy\">Your personal data</a></li>
                <li><a href=\"#rights\">Your rights</a></li>
                <li><a href=\"#cookies\">Cookies and storage</a></li>
                <li><a href=\"#contact\">Contact and complaints</a></li>
            </ol>
        </nav>

        <h2 id=\"terms\">1. Using {{ site_name }}</h2>
        <p>You must be at least 13 to create an account. Keep your password private; you are responsible for activity on your account. We may suspend accounts that post spam, abuse or illegal content.</p>

        <h2 id=\"content\">2. Your reviews</h2>
        <p>You keep the rights to what you write. By posting, you allow us to show it on {{ site_name }} until you delete it. Reviews must be honest and about the film or director, not attacks on people. Moderators may hide content that breaks these rules; hidden reviews stay visible to you with the reason.</p>

        <h2 id=\"privacy\">3. Your personal data</h2>
        <p><strong>Who we are.</strong> The data controller is the (fictional) {{ site_name }} project team.</p>
        <p><strong>What we collect and why.</strong></p>
        <ul>
            <li>Email address, display name and a hashed password: to run your account (lawful basis: <em>contract</em>, UK GDPR Art. 6(1)(b)).</li>
            <li>Reviews, ratings, reactions, director reviews and an optional avatar and bio: to provide the service you asked for (<em>contract</em>).</li>
            <li>Moderation notes and failed-login counts: to keep the community safe and secure (<em>legitimate interests</em>, Art. 6(1)(f)).</li>
        </ul>
        <p>We do not sell your data, use it for advertising or send it outside the service. We collect no special-category data. <strong>Retention:</strong> account data is kept while your account exists and deleted within 30 days of closing it; anonymous security logs are kept for up to 90 days.</p>

        <h2 id=\"rights\">4. Your rights</h2>
        <p>You can ask to <strong>access</strong>, <strong>correct</strong>, <strong>delete</strong> or <strong>export</strong> your data, and to <strong>restrict</strong> or <strong>object to</strong> how we use it. You can edit your profile and delete your reviews yourself at any time. We answer requests within one month.</p>

        <h2 id=\"cookies\">5. Cookies and storage</h2>
        <p><strong>Essential (always on):</strong> a session cookie that keeps you logged in and protects forms, a \"remember me\" cookie only if you tick that box, and <span class=\"font-mono\">cc_consent</span>, which remembers your cookie choice for 180 days.</p>
        <p><strong>Preferences (only if you choose \"Accept all\"):</strong> your site colour is remembered on this device in local storage. With \"Essential only\" it lasts until you close the browser. Neither is ever sent to us.</p>
        <p>There are no analytics or advertising cookies. You can change your mind at any time:</p>
        <form method=\"post\" action=\"{{ path(\x27app_cookie_consent\x27) }}\" class=\"mb-3\">
            <input type=\"hidden\" name=\"redirect\" value=\"{{ path(\x27app_terms\x27) }}#cookies\">
            <button type=\"submit\" name=\"choice\" value=\"reset\" class=\"btn btn-quiet\">Change my cookie choice</button>
        </form>

        <h2 id=\"contact\">6. Contact and complaints</h2>
        <p>Contact the (fictional) data protection lead at <span class=\"font-mono\">privacy@cinecritique.test</span>. If you are unhappy with our answer you can complain to the Information Commissioner\x27s Office (ico.org.uk).</p>

        <p class=\"mt-4\">
            {% if from_register %}
                <a href=\"{{ path(\x27app_register\x27) }}\"><span aria-hidden=\"true\">←</span> Back to create your account</a>
            {% else %}
                <a href=\"{{ path(\x27app_home\x27) }}\"><span aria-hidden=\"true\">←</span> Back to {{ site_name }}</a>
            {% endif %}
        </p>
    </article>
{% endblock %}
", "legal/terms.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\legal\\terms.html.twig");
    }
}
