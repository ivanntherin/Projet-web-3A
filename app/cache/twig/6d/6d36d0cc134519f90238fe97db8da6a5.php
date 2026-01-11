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

/* admin/comments.twig */
class __TwigTemplate_5525a04c8d1635ea5b3e54b2165bb60d extends Template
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
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "<div class=\"container mt-4\">
    <div class=\"d-flex justify-content-between align-items-center mb-4\">
        <h1>Modération des Commentaires</h1>
        <a href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/admin\" class=\"btn btn-secondary\">Retour au Dashboard</a>
    </div>

    <div class=\"card shadow-sm\">
        <div class=\"card-body\">
            <div class=\"table-responsive\">
                <table class=\"table table-hover align-middle\">
                    <thead class=\"table-dark\">
                        <tr>
                            <th>Auteur</th>
                            <th>Commentaire</th>
                            <th>Article</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th class=\"text-end\">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["comments"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["comment"]) {
            // line 26
            yield "                        <tr class=\"";
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "statut", [], "any", false, false, false, 26) == "En attente")) ? ("table-warning") : (""));
            yield "\">
                            <td class=\"fw-bold\">";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "nom_auteur", [], "any", false, false, false, 27), "html", null, true);
            yield "</td>
                            <td>
                                <small class=\"";
            // line 29
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "statut", [], "any", false, false, false, 29) == "En attente")) ? ("text-dark") : ("text-muted"));
            yield " d-block text-truncate\" style=\"max-width: 300px;\">
                                    ";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "contenu", [], "any", false, false, false, 30), "html", null, true);
            yield "
                                </small>
                            </td>
                            <td>
                                <span class=\"badge bg-info text-dark\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "article_titre", [], "any", false, false, false, 34), "html", null, true);
            yield "</span>
                            </td>
                            <td>";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "date_commentaire", [], "any", false, false, false, 36), "d/m/Y H:i"), "html", null, true);
            yield "</td>
                            <td>
                                ";
            // line 38
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "statut", [], "any", false, false, false, 38) == "Approuvé")) {
                // line 39
                yield "                                    <span class=\"badge bg-success\">Approuvé</span>
                                ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 40
$context["comment"], "statut", [], "any", false, false, false, 40) == "En attente")) {
                // line 41
                yield "                                    <span class=\"badge bg-warning text-dark\">En attente</span>
                                ";
            } else {
                // line 43
                yield "                                    <span class=\"badge bg-danger\">Rejeté</span>
                                ";
            }
            // line 45
            yield "                            </td>
                            <td class=\"text-end\">
                                ";
            // line 47
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "statut", [], "any", false, false, false, 47) != "Approuvé")) {
                // line 48
                yield "                                    <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
                yield "/admin/comments/approve/";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "id", [], "any", false, false, false, 48), "html", null, true);
                yield "\" class=\"btn btn-sm btn-success\" title=\"Approuver\">
                                        ✅
                                    </a>
                                ";
            }
            // line 52
            yield "                                <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
            yield "/admin/comments/delete/";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comment"], "id", [], "any", false, false, false, 52), "html", null, true);
            yield "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Supprimer ce commentaire ?');\" title=\"Supprimer\">
                                    🗑️
                                </a>
                            </td>
                        </tr>
                        ";
            $context['_iterated'] = true;
        }
        // line 57
        if (!$context['_iterated']) {
            // line 58
            yield "                        <tr>
                            <td colspan=\"6\" class=\"text-center py-4\">Aucun commentaire à modérer.</td>
                        </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['comment'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 62
        yield "                    </tbody>
                </table>
            </div>
        </div>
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
        return "admin/comments.twig";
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
        return array (  175 => 62,  166 => 58,  164 => 57,  151 => 52,  141 => 48,  139 => 47,  135 => 45,  131 => 43,  127 => 41,  125 => 40,  122 => 39,  120 => 38,  115 => 36,  110 => 34,  103 => 30,  99 => 29,  94 => 27,  89 => 26,  84 => 25,  63 => 7,  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/comments.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\admin\\comments.twig");
    }
}
