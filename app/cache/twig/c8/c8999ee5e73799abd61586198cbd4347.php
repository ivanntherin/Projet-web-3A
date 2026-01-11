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

/* base.twig */
class __TwigTemplate_ca2ba860e4d1910ab9d5b247d6f4d73d extends Template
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

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html>
<html lang=\"fr\" x-data=\"{ 
        theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
        isDyslexicFont: localStorage.getItem('dyslexicFont') === 'true' 
    }\" x-bind:data-bs-theme=\"theme\" >
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH\" crossorigin=\"anonymous\">
    <link rel=\"stylesheet\" href=\"https://fonts.googleapis.com/css?family=OpenDyslexic:400,700&display=swap\">

    <style>
        .d-font * { font-family: 'OpenDyslexic', sans-serif !important; }

        [data-bs-theme=\"dark\"] .bg-light {
            background-color: #212529 !important;
            color: #f8f9fa !important;
            border-color: #373b3e !important;
        }

        [data-bs-theme=\"dark\"] .bg-light a,
        [data-bs-theme=\"dark\"] .bg-light .nav-link {
            color: #cfd2d6 !important;
        }

        [data-bs-theme=\"dark\"] .bg-light a:hover,
        [data-bs-theme=\"dark\"] .bg-light .nav-link:hover,
        [data-bs-theme=\"dark\"] .bg-light .nav-link.active {
            color: #fff !important;
            background-color: rgba(255,255,255, 0.1) !important;
        }
    </style>
    
    <script defer src=\"https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js\"></script>
    <title>";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("page_title", $context)) ? (Twig\Extension\CoreExtension::default(($context["page_title"] ?? null), "Mon Blog")) : ("Mon Blog")), "html", null, true);
        yield "</title>
</head>
<body class=\"d-flex flex-column min-vh-100\" x-bind:class=\"{ 'd-font': isDyslexicFont }\">

    <nav class=\"navbar navbar-expand-lg navbar-dark bg-dark\">
      <div class=\"container\">
        <a class=\"navbar-brand\" href=\"";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/\">Mon Blog</a>
        
        <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#mainNavbar\">
          <span class=\"navbar-toggler-icon\"></span>
        </button>
        
        <div class=\"collapse navbar-collapse\" id=\"mainNavbar\">
          <ul class=\"navbar-nav me-auto mb-2 mb-lg-0\">
            <li class=\"nav-item\">
              <a class=\"nav-link active\" aria-current=\"page\" href=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/\">Accueil</a>
            </li>
            <li class=\"nav-item\">
              <a class=\"nav-link\" href=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/about\">À Propos</a>
            </li>
            <li class=\"nav-item\">
              <a class=\"nav-link\" href=\"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
        yield "/contact\">Contact</a>
            </li>
          </ul>
          
          <ul class=\"navbar-nav mb-2 mb-lg-0 d-flex flex-row gap-2\">
            ";
        // line 62
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "user_id", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 63
            yield "                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\" href=\"#\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                        👤 ";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "user_name", [], "any", false, false, false, 65), "html", null, true);
            yield "
                    </a>
                    <ul class=\"dropdown-menu dropdown-menu-end\">
                        ";
            // line 68
            if (CoreExtension::inFilter("admin_access", CoreExtension::getAttribute($this->env, $this->source, ($context["session"] ?? null), "permissions", [], "any", false, false, false, 68))) {
                // line 69
                yield "                            <li><a class=\"dropdown-item\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
                yield "/admin\">Tableau de bord</a></li>
                            <li><hr class=\"dropdown-divider\"></li>
                        ";
            }
            // line 72
            yield "                        
                        <li><a class=\"dropdown-item text-danger\" href=\"";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
            yield "/logout\">Se déconnecter</a></li>
                    </ul>
                </li>
            ";
        } else {
            // line 77
            yield "                <li class=\"nav-item\">
                    <a class=\"btn btn-outline-success\" href=\"";
            // line 78
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["base_url"] ?? null), "html", null, true);
            yield "/login\">
                        Connexion
                    </a>
                </li>
            ";
        }
        // line 83
        yield "
            <li class=\"nav-item\">
                <button 
                    @click=\"theme = (theme === 'dark' ? 'light' : 'dark'); localStorage.setItem('theme', theme)\" 
                    class=\"btn btn-outline-light d-flex align-items-center\">
                    <span x-show=\"theme === 'light'\">☀️ Clair</span>
                    <span x-show=\"theme === 'dark'\">🌙 Foncé</span>
                </button>
            </li>
            
            <li class=\"nav-item\">
                <button 
                    @click=\"isDyslexicFont = !isDyslexicFont; localStorage.setItem('dyslexicFont', isDyslexicFont)\" 
                    class=\"btn btn-outline-info d-flex align-items-center\">
                    <span x-show=\"!isDyslexicFont\">🔡 Standard</span>
                    <span x-show=\"isDyslexicFont\">🅰️ Dyslexie</span>
                </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class=\"container mt-4 mb-5\">
        ";
        // line 107
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 108
        yield "    </main>

    <footer class=\"mt-auto py-3 bg-light text-center\">
        &copy; ";
        // line 111
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " Mon Blog.
    </footer>

    <script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js\"></script>
</body>
</html>";
        yield from [];
    }

    // line 107
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.twig";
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
        return array (  207 => 107,  196 => 111,  191 => 108,  189 => 107,  163 => 83,  155 => 78,  152 => 77,  145 => 73,  142 => 72,  135 => 69,  133 => 68,  127 => 65,  123 => 63,  121 => 62,  113 => 57,  107 => 54,  101 => 51,  89 => 42,  80 => 36,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "base.twig", "C:\\xampp\\htdocs\\Projet-web-3A-Polytech\\app\\Views\\base.twig");
    }
}
