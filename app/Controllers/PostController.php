<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\PostModel;
use App\Models\CommentModel;

class PostController extends BaseController {
    private PostModel $postModel;

    public function __construct() {
        parent::__construct(); 
        $this->postModel = new PostModel();
    }

    public function index(): void {
        $posts = $this->postModel->findAll();
        $this->render('home.twig', [
            'page_title' => 'Tous les articles',
            'posts' => $posts
        ]);
    }

    public function show(int $id): void {
        $post = $this->postModel->find($id);

        if (!$post) {
            (new HomeController())->error404();
            return;
        }

        $commentModel = new CommentModel();
        $comments = $commentModel->findByPostId($id);

        $this->render('post_show.twig', [
            'page_title' => $post->titre,
            'post' => $post,
            'comments' => $comments
        ]);
    }

    public function addComment(int $id): void {
        if (empty($_POST['pseudo']) || empty($_POST['contenu'])) {
            header("Location: /post/$id"); 
            exit;
        }

        $data = [
            'article_id' => $id,
            'nom_auteur' => strip_tags(trim($_POST['pseudo'])),
            'contenu'    => strip_tags(trim($_POST['contenu'])),
            'statut'     => 'En attente'
        ];

        $commentModel = new CommentModel();
        $commentModel->create($data);
        
        header('Location: ' . BASE_URL . '/post/' . $id);
        exit;
    }
}