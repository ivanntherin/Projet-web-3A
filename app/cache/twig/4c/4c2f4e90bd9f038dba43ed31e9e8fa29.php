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

/* createlogin.twig */
class __TwigTemplate_d43604d9ca221d0b3a37f045eda8c3d2 extends Template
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
        yield "Créer un compte";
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
                <div class=\"card-header bg-success text-white text-center py-3\">
                    <h2 class=\"h4 mb-0\">Créer un compte</h2>
                </div>
                
                <div class=\"card-body p-4\">
                    ";
        // line 16
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 17
            yield "                        <div class=\"alert alert-danger d-flex align-items-center\" role=\"alert\">
                            ⚠️ ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["error"] ?? null), "html", null, true);
            yield "
                        </div>
                    ";
        }
        // line 21
        yield "
                    <form action=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/register\" method=\"POST\">
                        
                        <div class=\"mb-3\">
                            <label for=\"username\" class=\"form-label\">Nom d'utilisateur</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light\">👤</span>
                                <input type=\"text\" class=\"form-control\" id=\"username\" name=\"username\" required 
                                       placeholder=\"Ex: VTT_Rider_69\" 
                                       value=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["last_username"] ?? null), "html", null, true);
        yield "\">
                            </div>
                        </div>

                        <div class=\"mb-3\">
                            <label for=\"email\" class=\"form-label\">Adresse Email</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light\">📧</span>
                                <input type=\"email\" class=\"form-control\" id=\"email\" name=\"email\" required 
                                       placeholder=\"Ex: moi@exemple.com\" 
                                       value=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["last_email"] ?? null), "html", null, true);
        yield "\">
                            </div>
                        </div>

                        <div class=\"mb-4\">
                            <label for=\"password\" class=\"form-label\">Mot de passe</label>
                            <div class=\"input-group\">
                                <span class=\"input-group-text bg-light\">🔒</span>
                                <input type=\"password\" class=\"form-control\" id=\"password\" name=\"password\" required placeholder=\"********\">
                            </div>
                            <div class=\"form-text text-muted small\">
                                Utilisez au moins 8 caractères.
                            </div>
                        </div>

                        <div class=\"d-grid gap-2\">
                            <button type=\"submit\" class=\"btn btn-success btn-lg\">
                                S'inscrire
                            </button>
                        </div>

                    </form>
                </div>

                <div class=\"card-footer text-center py-3 bg-light\">
                    <span class=\"text-muted\">Déjà un compte ?</span>
                    <a href=\"";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/login\" class=\"text-success fw-bold text-decoration-none\">
                        Se connecter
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
        return "createlogin.twig";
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
        return array (  149 => 66,  120 => 40,  107 => 30,  96 => 22,  93 => 21,  87 => 18,  84 => 17,  82 => 16,  70 => 6,  63 => 5,  52 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "createlogin.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\createlogin.twig");
    }
}
