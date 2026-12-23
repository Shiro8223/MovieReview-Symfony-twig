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

/* home/index.html.twig */
class __TwigTemplate_c701f267e19f54a51827d8e9ba3f4ae2 extends Template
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
            'hero' => [$this, 'block_hero'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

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

        yield "Honest movie reviews";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_hero(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "hero"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "hero"));

        // line 11
        yield "    ";
        // line 22
        yield "    ";
        $context["spotlight"] = Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["top_rated"]) || array_key_exists("top_rated", $context) ? $context["top_rated"] : (function () { throw new RuntimeError('Variable "top_rated" does not exist.', 22, $this->source); })()), 0, 6);
        // line 23
        yield "    <section class=\"spotlight\" aria-roledescription=\"carousel\" aria-label=\"Spotlight: top-rated films\"
             data-controller=\"carousel\" data-carousel-interval-value=\"7000\"
             data-action=\"mouseenter->carousel#hold mouseleave->carousel#release focusin->carousel#hold focusout->carousel#release\">
        <div class=\"spotlight__stage\" data-carousel-target=\"viewport\" aria-live=\"off\">
            ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["spotlight"]) || array_key_exists("spotlight", $context) ? $context["spotlight"] : (function () { throw new RuntimeError('Variable "spotlight" does not exist.', 27, $this->source); })()));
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
            // line 28
            yield "                <div class=\"spotlight__slide ";
            yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 28)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("is-active") : (""));
            yield "\" role=\"group\" aria-roledescription=\"slide\"
                     aria-label=\"";
            // line 29
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 29), "html", null, true);
            yield " of ";
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["spotlight"]) || array_key_exists("spotlight", $context) ? $context["spotlight"] : (function () { throw new RuntimeError('Variable "spotlight" does not exist.', 29, $this->source); })())), "html", null, true);
            yield ": ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "title", [], "any", false, false, false, 29), "html", null, true);
            yield "\"
                     data-carousel-target=\"slide\" ";
            // line 30
            yield (string) (( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("hidden") : (""));
            yield ">
                    ";
            // line 31
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "posterFilename", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 32
                yield "                        <div class=\"spotlight__art\" aria-hidden=\"true\">
                            <div class=\"spotlight__art-glow\" style=\"--bg: url(\x27";
                // line 33
                yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "posterFilename", [], "any", false, false, false, 33)), "html", null, true);
                yield "\x27)\"></div>
                        </div>
                        ";
                // line 37
                yield "                        <div class=\"spotlight__frame container\" aria-hidden=\"true\">
                            <img class=\"spotlight__art-img\" src=\"";
                // line 38
                yield (string) $this->escaper->escape($this->extensions['App\Twig\AppExtension']->uploadUrl(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "posterFilename", [], "any", false, false, false, 38)), "html", null, true);
                yield "\" alt=\"\" ";
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("loading=\"lazy\""));
                yield ">
                        </div>
                    ";
            }
            // line 41
            yield "                    <div class=\"spotlight__shade\" aria-hidden=\"true\"></div>
                    <div class=\"container\">
                        <a class=\"spotlight__link spotlight__inner\" href=\"";
            // line 43
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "slug", [], "any", false, false, false, 43)]), "html", null, true);
            yield "\">
                            <div class=\"spotlight__kicker\">Spotlight &middot; #";
            // line 44
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 44), "html", null, true);
            yield " top rated</div>
                            <h2 class=\"spotlight__title\">";
            // line 45
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "title", [], "any", false, false, false, 45), "html", null, true);
            yield "</h2>
                            <p class=\"spotlight__meta mb-2\">";
            // line 46
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "releaseYear", [], "any", false, false, false, 46), "html", null, true);
            yield " &middot; ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "runningTimeLabel", [], "any", false, false, false, 46), "html", null, true);
            yield " &middot; directed by ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "director", [], "any", false, false, false, 46), "name", [], "any", false, false, false, 46), "html", null, true);
            yield "</p>
                            ";
            // line 47
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "reviewCount", [], "any", false, false, false, 47) > 0)) {
                // line 48
                yield "                                <p class=\"mb-3\">";
                yield (string) $this->extensions['Awd\RatingBundle\Twig\RatingExtension']->renderStars($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "averageRating", [], "any", false, false, false, 48), ["size" => "md", "show_value" => true]);
                yield " <span class=\"spotlight__meta small\">from ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "reviewCount", [], "any", false, false, false, 48), "html", null, true);
                yield " ";
                yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "reviewCount", [], "any", false, false, false, 48) == 1)) ? ("review") : ("reviews"));
                yield "</span></p>
                            ";
            }
            // line 50
            yield "                            ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "synopsis", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<p class=\"spotlight__synopsis\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "synopsis", [], "any", false, false, false, 50), "html", null, true);
                yield "</p>";
            }
            // line 51
            yield "                            <span class=\"btn btn-warning mt-1\">Read the reviews <span aria-hidden=\"true\">→</span></span>
                        </a>
                    </div>
                </div>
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
        // line 56
        yield "        </div>

        ";
        // line 58
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["spotlight"]) || array_key_exists("spotlight", $context) ? $context["spotlight"] : (function () { throw new RuntimeError('Variable "spotlight" does not exist.', 58, $this->source); })())) > 1)) {
            // line 59
            yield "            <button type=\"button\" class=\"spot-edge spot-edge--prev\" data-action=\"carousel#previous\" data-carousel-target=\"edge\" aria-label=\"Previous film\" hidden>
                <span aria-hidden=\"true\">‹</span>
            </button>
            <button type=\"button\" class=\"spot-edge spot-edge--next\" data-action=\"carousel#next\" data-carousel-target=\"edge\" aria-label=\"Next film\" hidden>
                <span aria-hidden=\"true\">›</span>
            </button>
            <div class=\"spot-indicators\" data-carousel-target=\"controls\" hidden>
                <div class=\"container spot-indicators__row\" role=\"group\" aria-label=\"Choose a spotlight film\">
                    ";
            // line 67
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["spotlight"]) || array_key_exists("spotlight", $context) ? $context["spotlight"] : (function () { throw new RuntimeError('Variable "spotlight" does not exist.', 67, $this->source); })()));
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
                // line 68
                yield "                        <button type=\"button\" class=\"spot-ind\" data-action=\"carousel#goTo\" data-carousel-index-param=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 68), "html", null, true);
                yield "\" data-carousel-target=\"dot\"
                                aria-label=\"Show ";
                // line 69
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "title", [], "any", false, false, false, 69), "html", null, true);
                yield "\" title=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "title", [], "any", false, false, false, 69), "html", null, true);
                yield "\" ";
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 69)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("aria-current=\"true\"") : (""));
                yield ">
                            <span class=\"spot-ind__bar\" aria-hidden=\"true\"><span class=\"spot-ind__fill\"></span></span>
                        </button>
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
            // line 73
            yield "                </div>
            </div>
        ";
        }
        // line 76
        yield "    </section>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 79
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

        // line 80
        yield "    <section class=\"mb-5\" aria-labelledby=\"top-rated-heading\">
        <div class=\"section-head\">
            <h2 id=\"top-rated-heading\" class=\"h3\">Top rated</h2>
            <p>Ranked by weighted rating, so films need several reviews to reach the top.</p>
        </div>
        <div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3\">
            ";
        // line 86
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["top_rated"]) || array_key_exists("top_rated", $context) ? $context["top_rated"] : (function () { throw new RuntimeError('Variable "top_rated" does not exist.', 86, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["movie"]) {
            // line 87
            yield "                <div class=\"col\">";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_movie_card.html.twig");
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
        // line 88
        if (!$context['_iterated']) {
            // line 89
            yield "                <p class=\"text-body-secondary\">No reviews yet. Be the first!</p>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['movie'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 91
        yield "        </div>
        ";
        // line 92
        yield (string) $this->getMacroNamespace()->call("section_cta", [$this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["sort" => "top"]), "Browse every film by rating", ((isset($context["movie_count"]) || array_key_exists("movie_count", $context) ? $context["movie_count"] : (function () { throw new RuntimeError('Variable "movie_count" does not exist.', 92, $this->source); })()) . " films")], $context, 92, $this->source);
        yield "
    </section>

    ";
        // line 95
        if ((($tmp = (isset($context["top_directors"]) || array_key_exists("top_directors", $context) ? $context["top_directors"] : (function () { throw new RuntimeError('Variable "top_directors" does not exist.', 95, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 96
            yield "        <section class=\"mb-5\" aria-labelledby=\"directors-heading\">
            <div class=\"section-head\">
                <h2 id=\"directors-heading\" class=\"h3\">Directors to explore</h2>
                <p>Rated by members for their whole body of work, not just one film.</p>
            </div>
            <div class=\"row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3\">
                ";
            // line 102
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["top_directors"]) || array_key_exists("top_directors", $context) ? $context["top_directors"] : (function () { throw new RuntimeError('Variable "top_directors" does not exist.', 102, $this->source); })()));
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
                // line 103
                yield "                    <div class=\"col\">";
                yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "director/_director_card.html.twig", ["row" => $context["row"]]);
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
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 105
            yield "            </div>
            ";
            // line 106
            yield (string) $this->getMacroNamespace()->call("section_cta", [$this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_director_index", ["sort" => "top"]), "Explore all directors", null], $context, 106, $this->source);
            yield "
        </section>
    ";
        }
        // line 109
        yield "
    <div class=\"row g-4\">
        <section class=\"col-lg-7\" aria-labelledby=\"latest-heading\">
            <div class=\"section-head\"><h2 id=\"latest-heading\" class=\"h3\">Latest reviews</h2></div>
            ";
        // line 113
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latest_reviews"]) || array_key_exists("latest_reviews", $context) ? $context["latest_reviews"] : (function () { throw new RuntimeError('Variable "latest_reviews" does not exist.', 113, $this->source); })()));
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
            // line 114
            yield "                ";
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_review_card.html.twig", ["review" => $context["review"], "show_movie" => true]);
            yield "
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
        // line 115
        if (!$context['_iterated']) {
            // line 116
            yield "                <p class=\"text-body-secondary\">Nothing here yet.</p>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['review'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 118
        yield "            ";
        yield (string) $this->getMacroNamespace()->call("section_cta", [$this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_review_index"), "Read all reviews", ((isset($context["review_count"]) || array_key_exists("review_count", $context) ? $context["review_count"] : (function () { throw new RuntimeError('Variable "review_count" does not exist.', 118, $this->source); })()) . " reviews")], $context, 118, $this->source);
        yield "
        </section>

        <section class=\"col-lg-5\" aria-labelledby=\"recent-heading\">
            <div class=\"section-head\"><h2 id=\"recent-heading\" class=\"h3\">Recently added</h2></div>
            <ul class=\"list-unstyled recent-list\">
                ";
        // line 124
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["recent_movies"]) || array_key_exists("recent_movies", $context) ? $context["recent_movies"] : (function () { throw new RuntimeError('Variable "recent_movies" does not exist.', 124, $this->source); })()));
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
            // line 125
            yield "                    <li class=\"d-flex gap-3 align-items-center position-relative\">
                        <div class=\"recent-list__poster\">";
            // line 126
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "_partials/_poster.html.twig", ["movie" => $context["movie"]]);
            yield "</div>
                        <div>
                            <a href=\"";
            // line 128
            yield (string) $this->escaper->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "slug", [], "any", false, false, false, 128)]), "html", null, true);
            yield "\" class=\"fw-semibold stretched-link\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "title", [], "any", false, false, false, 128), "html", null, true);
            yield "</a>
                            <div class=\"small text-body-secondary\">";
            // line 129
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "releaseYear", [], "any", false, false, false, 129), "html", null, true);
            yield " &middot; ";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "director", [], "any", false, false, false, 129), "name", [], "any", false, false, false, 129), "html", null, true);
            yield "</div>
                            ";
            // line 130
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "addedBy", [], "any", false, false, false, 130)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<div class=\"small text-body-secondary\">added by ";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["movie"], "addedBy", [], "any", false, false, false, 130), "displayName", [], "any", false, false, false, 130), "html", null, true);
                yield "</div>";
            }
            // line 131
            yield "                        </div>
                    </li>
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
        // line 134
        yield "            </ul>
            ";
        // line 135
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 136
            yield "                ";
            yield (string) $this->getMacroNamespace()->call("section_cta", [$this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_new"), "Can\x27t find a film? Add it", null], $context, 136, $this->source);
            yield "
            ";
        } else {
            // line 138
            yield "                ";
            yield (string) $this->getMacroNamespace()->call("section_cta", [$this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_movie_index", ["sort" => "newest"]), "See everything recently added", null], $context, 138, $this->source);
            yield "
            ";
        }
        // line 140
        yield "        </section>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "section_cta" => new \Twig\TwigMacro("section_cta", function ($href = null, $text = null, $detail = null, ...$varargs): string|Markup {
                // line 6
                $macros = $this->macros;
                $context = [
                    "href" => $href,
                    "text" => $text,
                    "detail" => $detail,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "section_cta"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "section_cta"));

                    // line 7
                    yield "    <a class=\"section-cta\" href=\"";
                    yield (string) $this->escaper->escape((isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 7, $this->source); })()), "html", null, true);
                    yield "\"><span>";
                    yield (string) $this->escaper->escape((isset($context["text"]) || array_key_exists("text", $context) ? $context["text"] : (function () { throw new RuntimeError('Variable "text" does not exist.', 7, $this->source); })()), "html", null, true);
                    if ((($tmp = (isset($context["detail"]) || array_key_exists("detail", $context) ? $context["detail"] : (function () { throw new RuntimeError('Variable "detail" does not exist.', 7, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " <small>";
                        yield (string) $this->escaper->escape((isset($context["detail"]) || array_key_exists("detail", $context) ? $context["detail"] : (function () { throw new RuntimeError('Variable "detail" does not exist.', 7, $this->source); })()), "html", null, true);
                        yield "</small>";
                    }
                    yield "</span><span class=\"section-cta__arrow\" aria-hidden=\"true\">→</span></a>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["href" => false, "text" => false, "detail" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home/index.html.twig";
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
        return array (  610 => 7,  592 => 6,  575 => 140,  569 => 138,  563 => 136,  561 => 135,  558 => 134,  541 => 131,  535 => 130,  529 => 129,  523 => 128,  518 => 126,  515 => 125,  498 => 124,  488 => 118,  480 => 116,  478 => 115,  463 => 114,  445 => 113,  439 => 109,  433 => 106,  430 => 105,  412 => 103,  395 => 102,  387 => 96,  385 => 95,  379 => 92,  376 => 91,  368 => 89,  366 => 88,  351 => 87,  333 => 86,  325 => 80,  312 => 79,  300 => 76,  295 => 73,  272 => 69,  267 => 68,  250 => 67,  240 => 59,  238 => 58,  234 => 56,  215 => 51,  208 => 50,  198 => 48,  196 => 47,  188 => 46,  184 => 45,  180 => 44,  176 => 43,  172 => 41,  164 => 38,  161 => 37,  156 => 33,  153 => 32,  151 => 31,  147 => 30,  139 => 29,  134 => 28,  117 => 27,  111 => 23,  108 => 22,  106 => 11,  93 => 10,  70 => 3,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Honest movie reviews{% endblock %}

{# Boxy, full-width \"see more\" link closing a section: big target, arrow, count as a reason to click. #}
{% macro section_cta(href, text, detail) %}
    <a class=\"section-cta\" href=\"{{ href }}\"><span>{{ text }}{% if detail %} <small>{{ detail }}</small>{% endif %}</span><span class=\"section-cta__arrow\" aria-hidden=\"true\">→</span></a>
{% endmacro %}

{% block hero %}
    {#
        Spotlight carousel. Each slide blends the film\x27s poster into the header the way streaming services do:
        a blurred colour wash plus the poster itself at full header height, faded out at its edges so it reads
        as part of the backdrop rather than a pasted-on rectangle. The whole slide links to the film.

        carousel_controller.js cross-fades slides every 7 s in a loop. Edge zones on the left and right reveal
        previous/next arrows on hover or keyboard focus. The indicator row spans the full width; its active
        segment fills up as a countdown, and clicking a segment shows that film and holds it for twice the cycle.
        Rotation pauses while the pointer or focus is inside and never runs for people who prefer reduced motion.
        Without JavaScript the first slide simply shows.
    #}
    {% set spotlight = top_rated|slice(0, 6) %}
    <section class=\"spotlight\" aria-roledescription=\"carousel\" aria-label=\"Spotlight: top-rated films\"
             data-controller=\"carousel\" data-carousel-interval-value=\"7000\"
             data-action=\"mouseenter->carousel#hold mouseleave->carousel#release focusin->carousel#hold focusout->carousel#release\">
        <div class=\"spotlight__stage\" data-carousel-target=\"viewport\" aria-live=\"off\">
            {% for movie in spotlight %}
                <div class=\"spotlight__slide {{ loop.first ? \x27is-active\x27 }}\" role=\"group\" aria-roledescription=\"slide\"
                     aria-label=\"{{ loop.index }} of {{ spotlight|length }}: {{ movie.title }}\"
                     data-carousel-target=\"slide\" {{ not loop.first ? \x27hidden\x27 }}>
                    {% if movie.posterFilename %}
                        <div class=\"spotlight__art\" aria-hidden=\"true\">
                            <div class=\"spotlight__art-glow\" style=\"--bg: url(\x27{{ upload_url(movie.posterFilename) }}\x27)\"></div>
                        </div>
                        {# The poster sits inside a container-width frame, so its right edge lines up with the content
                           edge exactly as the text does on the left: equal room for both edge arrows. #}
                        <div class=\"spotlight__frame container\" aria-hidden=\"true\">
                            <img class=\"spotlight__art-img\" src=\"{{ upload_url(movie.posterFilename) }}\" alt=\"\" {{ loop.first ? \x27\x27 : \x27loading=\"lazy\"\x27 }}>
                        </div>
                    {% endif %}
                    <div class=\"spotlight__shade\" aria-hidden=\"true\"></div>
                    <div class=\"container\">
                        <a class=\"spotlight__link spotlight__inner\" href=\"{{ path(\x27app_movie_show\x27, {slug: movie.slug}) }}\">
                            <div class=\"spotlight__kicker\">Spotlight &middot; #{{ loop.index }} top rated</div>
                            <h2 class=\"spotlight__title\">{{ movie.title }}</h2>
                            <p class=\"spotlight__meta mb-2\">{{ movie.releaseYear }} &middot; {{ movie.runningTimeLabel }} &middot; directed by {{ movie.director.name }}</p>
                            {% if movie.reviewCount > 0 %}
                                <p class=\"mb-3\">{{ awd_rating_stars(movie.averageRating, {size: \x27md\x27, show_value: true}) }} <span class=\"spotlight__meta small\">from {{ movie.reviewCount }} {{ movie.reviewCount == 1 ? \x27review\x27 : \x27reviews\x27 }}</span></p>
                            {% endif %}
                            {% if movie.synopsis %}<p class=\"spotlight__synopsis\">{{ movie.synopsis }}</p>{% endif %}
                            <span class=\"btn btn-warning mt-1\">Read the reviews <span aria-hidden=\"true\">→</span></span>
                        </a>
                    </div>
                </div>
            {% endfor %}
        </div>

        {% if spotlight|length > 1 %}
            <button type=\"button\" class=\"spot-edge spot-edge--prev\" data-action=\"carousel#previous\" data-carousel-target=\"edge\" aria-label=\"Previous film\" hidden>
                <span aria-hidden=\"true\">‹</span>
            </button>
            <button type=\"button\" class=\"spot-edge spot-edge--next\" data-action=\"carousel#next\" data-carousel-target=\"edge\" aria-label=\"Next film\" hidden>
                <span aria-hidden=\"true\">›</span>
            </button>
            <div class=\"spot-indicators\" data-carousel-target=\"controls\" hidden>
                <div class=\"container spot-indicators__row\" role=\"group\" aria-label=\"Choose a spotlight film\">
                    {% for movie in spotlight %}
                        <button type=\"button\" class=\"spot-ind\" data-action=\"carousel#goTo\" data-carousel-index-param=\"{{ loop.index0 }}\" data-carousel-target=\"dot\"
                                aria-label=\"Show {{ movie.title }}\" title=\"{{ movie.title }}\" {{ loop.first ? \x27aria-current=\"true\"\x27 }}>
                            <span class=\"spot-ind__bar\" aria-hidden=\"true\"><span class=\"spot-ind__fill\"></span></span>
                        </button>
                    {% endfor %}
                </div>
            </div>
        {% endif %}
    </section>
{% endblock %}

{% block body %}
    <section class=\"mb-5\" aria-labelledby=\"top-rated-heading\">
        <div class=\"section-head\">
            <h2 id=\"top-rated-heading\" class=\"h3\">Top rated</h2>
            <p>Ranked by weighted rating, so films need several reviews to reach the top.</p>
        </div>
        <div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3\">
            {% for movie in top_rated %}
                <div class=\"col\">{{ include(\x27_partials/_movie_card.html.twig\x27) }}</div>
            {% else %}
                <p class=\"text-body-secondary\">No reviews yet. Be the first!</p>
            {% endfor %}
        </div>
        {{ _self.section_cta(path(\x27app_movie_index\x27, {sort: \x27top\x27}), \x27Browse every film by rating\x27, movie_count ~ \x27 films\x27) }}
    </section>

    {% if top_directors %}
        <section class=\"mb-5\" aria-labelledby=\"directors-heading\">
            <div class=\"section-head\">
                <h2 id=\"directors-heading\" class=\"h3\">Directors to explore</h2>
                <p>Rated by members for their whole body of work, not just one film.</p>
            </div>
            <div class=\"row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3\">
                {% for row in top_directors %}
                    <div class=\"col\">{{ include(\x27director/_director_card.html.twig\x27, {row: row}) }}</div>
                {% endfor %}
            </div>
            {{ _self.section_cta(path(\x27app_director_index\x27, {sort: \x27top\x27}), \x27Explore all directors\x27, null) }}
        </section>
    {% endif %}

    <div class=\"row g-4\">
        <section class=\"col-lg-7\" aria-labelledby=\"latest-heading\">
            <div class=\"section-head\"><h2 id=\"latest-heading\" class=\"h3\">Latest reviews</h2></div>
            {% for review in latest_reviews %}
                {{ include(\x27_partials/_review_card.html.twig\x27, {review: review, show_movie: true}) }}
            {% else %}
                <p class=\"text-body-secondary\">Nothing here yet.</p>
            {% endfor %}
            {{ _self.section_cta(path(\x27app_review_index\x27), \x27Read all reviews\x27, review_count ~ \x27 reviews\x27) }}
        </section>

        <section class=\"col-lg-5\" aria-labelledby=\"recent-heading\">
            <div class=\"section-head\"><h2 id=\"recent-heading\" class=\"h3\">Recently added</h2></div>
            <ul class=\"list-unstyled recent-list\">
                {% for movie in recent_movies %}
                    <li class=\"d-flex gap-3 align-items-center position-relative\">
                        <div class=\"recent-list__poster\">{{ include(\x27_partials/_poster.html.twig\x27, {movie: movie}) }}</div>
                        <div>
                            <a href=\"{{ path(\x27app_movie_show\x27, {slug: movie.slug}) }}\" class=\"fw-semibold stretched-link\">{{ movie.title }}</a>
                            <div class=\"small text-body-secondary\">{{ movie.releaseYear }} &middot; {{ movie.director.name }}</div>
                            {% if movie.addedBy %}<div class=\"small text-body-secondary\">added by {{ movie.addedBy.displayName }}</div>{% endif %}
                        </div>
                    </li>
                {% endfor %}
            </ul>
            {% if is_granted(\x27ROLE_USER\x27) %}
                {{ _self.section_cta(path(\x27app_movie_new\x27), \x27Can\\\x27t find a film? Add it\x27, null) }}
            {% else %}
                {{ _self.section_cta(path(\x27app_movie_index\x27, {sort: \x27newest\x27}), \x27See everything recently added\x27, null) }}
            {% endif %}
        </section>
    </div>
{% endblock %}
", "home/index.html.twig", "C:\\Users\\Elven\\Downloads\\MovieReviews\\templates\\home\\index.html.twig");
    }
}
