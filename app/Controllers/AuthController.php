<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
    }

   
    public function showLogin()
    {
        $successMessage = null;
        if (isset($_SESSION['flash_success'])) {
            $successMessage = $_SESSION['flash_success'];
            unset($_SESSION['flash_success']); 
        }

        echo $this->render('login.twig', [
            'success' => $successMessage
        ]);
    }

    public function processLogin()
    {
        $input = $_POST['username'] ?? ''; 
        $password = $_POST['password'] ?? '';

        if (empty($input) || empty($password)) {
            echo $this->render('login.twig', ['error' => 'Champs requis']);
            return;
        }

        $user = $this->userModel->findByEmailOrUsername($input);

        if ($user && password_verify($password, $user->mot_de_passe)) {
            
            if (isset($user->est_actif) && $user->est_actif == 0) {
                echo $this->render('login.twig', ['error' => 'Compte désactivé.']);
                return;
            }

            $permissions = $this->userModel->getPermissions($user->id);
            $this->session->set('user_id', $user->id);
            $this->session->set('user_name', $user->nom_utilisateur);
            $this->session->set('user_email', $user->email);
            $this->session->set('permissions', $permissions);

            $peutAccederAdmin = in_array('admin_access', $permissions) || in_array('article_creer', $permissions);

            if ($peutAccederAdmin) {
                $this->session->set('user_role', 'admin_access');
                header('Location: ' . BASE_URL . '/admin');
            } else {
                $this->session->set('user_role', 'user');
                header('Location: ' . BASE_URL . '/');
            }
            exit;

        } else {
            echo $this->render('login.twig', ['error' => 'Identifiants incorrects.']);
        }
    }


    public function showRegister()
    {
        echo $this->render('createlogin.twig');
    }

    public function processRegister()
    {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $renderError = function($msg) use ($username, $email) {
            echo $this->render('createlogin.twig', [
                'error' => $msg,
                'last_username' => $username,
                'last_email' => $email
            ]);
        };

        if (empty($username) || empty($email) || empty($password)) {
            $renderError('Tous les champs sont requis.');
            return;
        }

        if (strlen($password) < 8) {
            $renderError('Le mot de passe doit faire au moins 8 caractères.');
            return;
        }

        if ($this->userModel->findByEmailOrUsername($username) || $this->userModel->findByEmailOrUsername($email)) {
            $renderError('Ce pseudo ou cet email est déjà utilisé.');
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data = [
            'nom_utilisateur' => $username,
            'email' => $email,
            'mot_de_passe' => $hashedPassword,
            'date_inscription' => date('Y-m-d H:i:s')
        ];

        if ($this->userModel->create($data)) {
            $_SESSION['flash_success'] = "Compte créé avec succès ! Connectez-vous.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        } else {
            $renderError('Erreur technique lors de l\'inscription.');
        }
    }

    
    public function logout()
    {
        $this->session->destroy();
        
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}