<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\PostModel;

class HomeController extends BaseController {
    private PostModel $postModel;

    public function __construct() {
        parent::__construct(); 
        $this->postModel = new PostModel();
    }

    public function index(): void {
        $posts = $this->postModel->findAll();

        $this->render('home.twig', [
            'page_title' => 'Accueil du Blog',
            'posts' => $posts
        ]);
    }
    
    public function error404(): void {
        http_response_code(404);
        $this->render('errors/404.twig', [
            'page_title' => 'Page non trouvée'
        ]);
    }

    public function about(): void {
        $this->render('about.twig', [
            'page_title' => 'À Propos de ce Blog'
        ]);
    }

    public function contact(): void {
        $errors = [];
        $success_message = $this->session->get('contact_success_message');
        $this->session->remove('contact_success_message');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $message = trim($_POST['message'] ?? '');

            if (empty($name)) $errors['name'] = "Le nom est requis.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "L'adresse email est invalide.";
            if (empty($message)) $errors['message'] = "Le message est requis.";

            if (empty($errors)) {
                $this->logger->info("Contact: $name ($email)");
                $this->session->set('contact_success_message', 'Votre message a bien été envoyé !');
                header('Location: ' . BASE_URL . '/contact');
                exit;
            }
        }

        $this->render('contact.twig', [
            'page_title' => 'Contactez-nous',
            'errors' => $errors,
            'success_message' => $success_message,
            'old_input' => $_POST ?? []
        ]);
    }
}