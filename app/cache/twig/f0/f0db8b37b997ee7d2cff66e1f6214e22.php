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

/* login.twig */
class __TwigTemplate_eb263bc98742a98846e61a349577e850 extends Template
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
        yield "Connexion";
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
        yield "<div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
        <div class=\"col-md-6 col-lg-5\">
            
            <div class=\"card shadow-lg border-0 rounded-3\">
                <div class=\"card-header bg-primary text-white text-center py-3\">
                    <h2 class=\"h4 mb-0\">Connexion</h2>
                </div>

                <div class=\"card-body p-4\">
                    ";
        // line 16
        if ((($tmp = ($context["success"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 17
            yield "                        <div class=\"alert alert-success alert-dismissible fade show\" role=\"alert\">
                            ✅ ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["success"] ?? null), "html", null, true);
            yield "
                            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                        </div>
                    ";
        }
        // line 22
        yield "
                    ";
        // line 23
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "                        <div class=\"alert alert-danger d-flex align-items-center\" role=\"alert\">
                            ⚠️ ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["error"] ?? null), "html", null, true);
            yield "
                        </div>
                    ";
        }
        // line 28
        yield "
                    <form action=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/login\" method=\"POST\">
                        <div class=\"mb-3\">
                            <label for=\"username\" class=\"form-label\">Nom d'utilisateur ou Email</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light\">👤</span>
                                <input type=\"text\" class=\"form-control\" id=\"username\" name=\"username\" required placeholder=\"Ex: VTT_Rider_69\">
                            </div>
                        </div>

                        <div class=\"mb-4\">
                            <label for=\"password\" class=\"form-label\">Mot de passe</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light\">🔒</span>
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\" required placeholder=\"********\">
                            </div>
                        </div>

                        <div class=\"d-grid gap-2\">
                            <button type=\"submit\" class=\"btn btn-primary btn-lg\">Se connecter</button>
                        </div>
                    </form>
                </div>

                <div class=\"card-footer text-center py-3 bg-light\">
                    <span class=\"text-muted\">Pas encore de compte ?</span>
                    <a href=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/register\" class=\"text-primary fw-bold text-decoration-none\">
                        Créer un compte
                    </a>
                </div>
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
        return "login.twig";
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
        return array (  139 => 54,  111 => 29,  108 => 28,  102 => 25,  99 => 24,  97 => 23,  94 => 22,  87 => 18,  84 => 17,  82 => 16,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "login.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\login.twig");
    }
}
