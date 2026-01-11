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

/* about.twig */
class __TwigTemplate_df83a3f3f2445701c30c9a629632d9dd extends Template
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
        yield "    <h1 class=\"mb-4\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["page_title"] ?? null), "html", null, true);
        yield "</h1>
    
    <div class=\"row\">
        <div class=\"col-md-8\">
            <p class=\"lead\">Bienvenue sur notre plateforme de blog full-stack développée avec passion !</p>
            
            <p>Ce projet est une démonstration concrète de l'utilisation de technologies modernes et de bonnes pratiques de développement web :</p>
            
            <ul>
                <li>**Backend :** PHP 8 (POO, MVC, Singletons)</li>
                <li>**Base de données :** MariaDB (via PDO)</li>
                <li>**Templating :** Twig 3</li>
                <li>**Frontend :** Bootstrap 5 (Mobile-First) et Alpine.js</li>
                <li>**Environnement :** XAMPP sur Windows</li>
            </ul>
            
            <p>L'approche **mobile-first** garantit une expérience utilisateur optimale sur tous les appareils.</p>
        </div>
        <div class=\"col-md-4\">
            <div class=\"card bg-light p-3\">
                <h5>Notre Mission</h5>
                <p>Partager des connaissances et des techniques de développement web propres et efficaces.</p>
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
        return "about.twig";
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
        return array (  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "about.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\about.twig");
    }
}
