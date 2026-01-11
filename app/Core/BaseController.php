<?php
namespace App\Core;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


abstract class BaseController {
    protected Environment $twig;
    protected SessionManager $session;
    protected Logger $logger;

    public function __construct() {
        $loader = new FilesystemLoader(dirname(__DIR__) . '/Views');
        $this->twig = new Environment($loader, [
            'cache' => dirname(__DIR__) . '/cache/twig',
        ]);

        $this->twig->addGlobal('base_url', BASE_URL);
        $this->session = SessionManager::getInstance();
        $this->logger = Logger::getInstance();
        
        $this->twig->addGlobal('session', $_SESSION);
    }

    protected function render(string $template, array $context = []): void {
        try {
            echo $this->twig->render($template, $context);
        } catch (\Exception $e) {
            $this->logger->error("Erreur de rendu Twig", $e);
            http_response_code(500);
            echo "Une erreur est survenue lors du rendu de la page."; 
        }
    }
}
