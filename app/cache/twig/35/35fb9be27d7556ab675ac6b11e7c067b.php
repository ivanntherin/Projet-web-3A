<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/dashboard.twig */
class __TwigTemplate_0fb6fa8f3b3cbe4298d82e89800f3186 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Administration";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "<div class=\"container-fluid\">
    <div class=\"row\">
        <nav class=\"col-md-3 col-lg-2 d-md-block bg-light sidebar collapse\" style=\"min-height: 100vh;\">
            <div class=\"position-sticky pt-3\">
                <ul class=\"nav flex-column\">
                    <li class=\"nav-item\">
                        <a class=\"nav-link active fw-bold\" href=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin\">
                            📊 Dashboard
                        </a>
                    </li>
                    
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin/posts\">
                            📝 Articles
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin/comments\">
                            💬 Commentaires
                        </a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin/users\">
                            👥 Utilisateurs
                        </a>
                    </li>
                    <li class=\"nav-item mt-4\">
                        <a class=\"nav-link text-danger\" href=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/logout\">
                            🚪 Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class=\"col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4\">
            <h1 class=\"h2 border-bottom pb-2 mb-3\">Tableau de Bord</h1>

            <div class=\"row g-4 mb-4\">
                <div class=\"col-md-4\">
                    <div class=\"card text-white bg-primary h-100 shadow-sm\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Articles publiés</h5>
                            <p class=\"display-4 fw-bold\">";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "articles", [], "any", false, false, false, 49), "html", null, true);
        yield "</p>
                        </div>
                    </div>
                </div>
                <div class=\"col-md-4\">
                    <div class=\"card text-white bg-success h-100 shadow-sm\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Utilisateurs</h5>
                            <p class=\"display-4 fw-bold\">";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "users", [], "any", false, false, false, 57), "html", null, true);
        yield "</p>
                        </div>
                    </div>
                </div>
                <div class=\"col-md-4\">
                    <div class=\"card text-white bg-warning h-100 shadow-sm\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title text-dark\">Commentaires</h5>
                            <p class=\"display-4 fw-bold text-dark\">";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["stats"] ?? null), "comments", [], "any", false, false, false, 65), "html", null, true);
        yield "</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class=\"h4 mt-5 mb-3\">Gestion des Articles</h2>
            <div class=\"table-responsive mb-4\">
                <table class=\"table table-striped table-hover\">
                    <thead class=\"table-dark\">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th class=\"text-end\">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
        // line 84
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["posts"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["post"]) {
            // line 85
            yield "                        <tr>
                            <td>#";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "id", [], "any", false, false, false, 86), "html", null, true);
            yield "</td>
                            <td>
                                <span class=\"fw-bold\">";
            // line 88
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "titre", [], "any", false, false, false, 88), "html", null, true);
            yield "</span>
                                <br>
                                <small class=\"text-muted\">Slug: ";
            // line 90
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "slug", [], "any", false, false, false, 90), "html", null, true);
            yield "</small>
                            </td>
                            <td>";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "date_creation", [], "any", false, false, false, 92), "d/m/Y H:i"), "html", null, true);
            yield "</td>
                            <td>
                                <span class=\"badge bg-";
            // line 94
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["post"], "statut", [], "any", false, false, false, 94) == "Publié")) ? ("success") : ("secondary"));
            yield "\">
                                    ";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "statut", [], "any", false, false, false, 95), "html", null, true);
            yield "
                                </span>
                            </td>
                            <td class=\"text-end\">
                                <a href=\"";
            // line 99
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
            yield "/admin/posts/edit/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "id", [], "any", false, false, false, 99), "html", null, true);
            yield "\" class=\"btn btn-sm btn-outline-primary\" title=\"Modifier\">
                                    ✏️
                                </a>
                                
                                <a href=\"";
            // line 103
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
            yield "/admin/posts/delete/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "id", [], "any", false, false, false, 103), "html", null, true);
            yield "\" 
                                   class=\"btn btn-sm btn-outline-danger\"
                                   onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');\"
                                   title=\"Supprimer\">
                                    🗑️
                                </a>
                            </td>
                        </tr>
                        ";
            $context['_iterated'] = true;
        }
        // line 111
        if (!$context['_iterated']) {
            // line 112
            yield "                        <tr>
                            <td colspan=\"5\" class=\"text-center py-4\">Aucun article trouvé.</td>
                        </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['post'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 116
        yield "                    </tbody>
                </table>
            </div>

            <h2>Actions Rapides</h2>
            <div class=\"btn-group\">
                <a href=\"";
        // line 122
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin/posts/create\" class=\"btn btn-outline-primary\">Nouveau Post</a>
                <a href=\"";
        // line 123
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/\" class=\"btn btn-outline-secondary\">Voir le site</a>
            </div>
        </main>
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/dashboard.twig";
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
    public function getDebugInfo(): array
    {
        return array (  260 => 123,  256 => 122,  248 => 116,  239 => 112,  237 => 111,  222 => 103,  213 => 99,  206 => 95,  202 => 94,  197 => 92,  192 => 90,  187 => 88,  182 => 86,  179 => 85,  174 => 84,  152 => 65,  141 => 57,  130 => 49,  111 => 33,  103 => 28,  95 => 23,  87 => 18,  78 => 12,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/dashboard.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\admin\\dashboard.twig");
    }
}
