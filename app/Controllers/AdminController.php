<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\PostModel;
use App\Models\UserModel;
use App\Models\TagModel;
use App\Models\CommentModel;

class AdminController extends BaseController
{
    private PostModel $postModel;
    private CommentModel $commentModel;
    private TagModel $tagModel;
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        
        if (!$this->session->get('user_id')) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $permissions = $this->session->get('permissions');
        $canAccess = in_array('admin_access', $permissions) || in_array('article_creer', $permissions);

        if (!is_array($permissions) || !$canAccess) {
            header('Location: ' . BASE_URL . '/'); 
            exit;
        }
        

        $this->postModel = new PostModel();
        $this->commentModel = new CommentModel();
        $this->userModel = new UserModel();
        $this->tagModel = new TagModel();
    }

    public function dashboard()
    {
        $posts = $this->postModel->findAll();
        $stats = [
            'articles' => count($posts),
            'users' => count($this->userModel->findAll()),
            'comments' => count($this->commentModel->findAllWithPostInfo())
        ];

        $this->render('admin/dashboard.twig', [
            'stats' => $stats,
            'page_title' => 'Tableau de Bord',
            'posts' => $posts 
        ]);
    }

    public function managePosts()
{
    if (!in_array('article_creer', $this->session->get('permissions')) && !in_array('article_editer_tous', $this->session->get('permissions'))) {
        header('Location: ' . BASE_URL . '/admin');
        exit;
    }

    $userId = $this->session->get('user_id');
    $userRole = $this->session->get('user_role');

    if (in_array('article_editer_tous', $this->session->get('permissions'))) {
        $posts = $this->postModel->findAll();
    } else {
        $posts = $this->postModel->findAllByUser($userId);
    }

    $this->render('admin/posts.twig', [
        'page_title' => 'Gestion des Articles',
        'posts' => $posts
    ]);
}

    public function createPost()
    {
        $tags = $this->tagModel->findAll();
        $this->render('admin/post_create.twig', [
            'page_title' => 'Nouvel Article',
            'tags' => $tags
        ]);
    }

    public function storePost()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = trim($_POST['titre']);
        $contenu = trim($_POST['contenu']);
        
        // On récupère le choix de l'utilisateur, mais on va le vérifier juste après
        $statut = $_POST['statut'];
        $selectedTags = $_POST['tags'] ?? [];

        // --- MODIFICATION SÉCURITÉ (CONFORMITÉ PDF) ---
        // On récupère les permissions de l'utilisateur connecté
        $permissions = $this->session->get('permissions');

        // Si l'utilisateur n'a pas la permission 'article_publier', on force le statut à 'Brouillon'
        if (!is_array($permissions) || !in_array('article_publier', $permissions)) {
            $statut = 'Brouillon';
        }
        // ---------------------------------------------

        $slug = $this->generateSlug($titre);

        $imagePath = null;
        $uploadResult = $this->handleImageUpload($_FILES['image_une'] ?? null, $slug);
        
        if (isset($uploadResult['error'])) {
            $this->render('admin/post_create.twig', [
                'error' => $uploadResult['error'],
                'old' => $_POST,
                'tags' => $this->tagModel->findAll()
            ]);
            return;
        }
        $imagePath = $uploadResult['path'];

        $data = [
            'titre' => $titre,
            'slug' => $slug,
            'contenu' => $contenu,
            'statut' => $statut, // Ici, c'est 'Brouillon' si pas les droits, sinon le choix user
            'image_une' => $imagePath,
            'utilisateur_id' => $this->session->get('user_id'),
            'date_creation' => date('Y-m-d H:i:s')
        ];

        if ($this->postModel->create($data)) {
            // Gestion des tags
            $postId = $this->db->lastInsertId();
            if (!empty($selectedTags)) {
                $this->tagModel->addTagsToPost($postId, $selectedTags);
            }
            
            header('Location: ' . BASE_URL . '/admin');
            exit;
        } else {
            $this->render('admin/post_create.twig', [
                'error' => "Erreur lors de la création.",
                'old' => $_POST,
                'tags' => $this->tagModel->findAll()
            ]);
        }
    }
}

    public function editPost(int $id)
    {
        $post = $this->postModel->find($id);

        $isOwner = ($post->utilisateur_id == $this->session->get('user_id'));
        $canEditOthers = in_array('article_editer_tous', $this->session->get('permissions'));

        if (!$isOwner && !$canEditOthers) {
            header('Location: ' . BASE_URL . '/admin/articles');
            exit;
        }
        if (!$post) { die("Article introuvable."); }

        $allTags = $this->tagModel->findAll();
        $currentTagIds = array_column($this->tagModel->getTagsByPostId($id), 'id');

        $this->render('admin/post_edit.twig', [
            'page_title' => 'Modifier l\'article',
            'post' => $post,
            'tags' => $allTags,
            'current_tag_ids' => $currentTagIds
        ]);
    }

    public function updatePost(int $id)
    {

         $post = $this->postModel->find($id);

        $isOwner = ($post->utilisateur_id == $this->session->get('user_id'));
        $canEditOthers = in_array('article_editer_tous', $this->session->get('permissions'));

        if (!$isOwner && !$canEditOthers) {
            header('Location: ' . BASE_URL . '/admin/articles');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre']);
            $contenu = trim($_POST['contenu']);
            $statut = $_POST['statut'];
            $selectedTags = $_POST['tags'] ?? [];
            
            $slug = $this->generateSlug($titre);
            $currentPost = $this->postModel->find($id);
            $imagePath = $currentPost->image_une; 

            if (!empty($_FILES['image_une']['name'])) {
                $uploadResult = $this->handleImageUpload($_FILES['image_une'], $slug);
                
                if (isset($uploadResult['error'])) {
                    $this->render('admin/post_edit.twig', [
                        'error' => $uploadResult['error'],
                        'post' => $currentPost,
                        'tags' => $this->tagModel->findAll(),
                        'current_tag_ids' => $selectedTags
                    ]);
                    return;
                }

                if ($currentPost->image_une) {
                    $oldFile = dirname(__DIR__, 2) . '/public/' . $currentPost->image_une;
                    if (file_exists($oldFile)) unlink($oldFile);
                }
                $imagePath = $uploadResult['path'];
            }

            $data = [
                'titre' => $titre,
                'slug' => $slug,
                'contenu' => $contenu,
                'statut' => $statut,
                'image_une' => $imagePath,
                'date_mise_a_jour' => date('Y-m-d H:i:s')
            ];

            if ($this->postModel->update($id, $data)) {
                // Gestion des tags
                if (isset($selectedTags)) {
                    $this->tagModel->addTagsToPost($id, $selectedTags);
                }
                header('Location: ' . BASE_URL . '/admin');
                exit;
            } else {
                $this->render('admin/post_edit.twig', [
                    'error' => "Erreur update.",
                    'post' => $currentPost,
                    'tags' => $this->tagModel->findAll(),
                    'current_tag_ids' => $selectedTags
                ]);
            }
        }
    }

    public function deletePost(int $id)
    {
        $post = $this->postModel->find($id);
        if ($post) {
            if ($post->image_une) {
                $pathToDelete = dirname(__DIR__, 2) . '/public/' . $post->image_une;
                if (file_exists($pathToDelete)) unlink($pathToDelete);
            }
            $this->postModel->delete($id);
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }
        die("Impossible de supprimer cet article.");
    }

    private function handleImageUpload($file, $slug)
    {
        if (!$file || $file['error'] !== 0) {
            return ['path' => null];
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            return ['error' => "Format non autorisé (JPG, PNG, WEBP)."];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['error' => "Image trop lourde (Max 2Mo)."];
        }

        $newFilename = $slug . '-' . uniqid() . '.' . $ext;
        $destination = dirname(__DIR__, 2) . '/public/uploads/' . $newFilename;

        if (!is_dir(dirname($destination))) {
            mkdir(dirname($destination), 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return ['path' => 'uploads/' . $newFilename];
        }

        return ['error' => "Erreur lors de l'enregistrement du fichier."];
    }

    private function generateSlug($string)
    {
        $slug = preg_replace('/[^A-Za-z0-9-]+/', '-', $string);
        $slug = preg_replace('/-+/', '-', $slug);
        return strtolower(trim($slug, '-'));
    }

    public function manageComments()
    {
        if (!in_array('commentaire_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        $comments = $this->commentModel->findAllWithPostInfo();
        $this->render('admin/comments.twig', ['comments' => $comments]);
    }

    public function approveComment(int $id)
    {
        if (!in_array('commentaire_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        $this->commentModel->approve($id);
        header('Location: ' . BASE_URL . '/admin/comments');
        exit;
    }

    public function deleteComment(int $id)
    {
        if (!in_array('commentaire_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        $this->commentModel->delete($id);
        header('Location: ' . BASE_URL . '/admin/comments');
        exit;
    }

    public function manageUsers()
    {
        if (!in_array('utilisateur_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        $users = $this->userModel->findAll();
        $this->render('admin/users.twig', ['users' => $users]);
    }

    public function deleteUser(int $id)
    {
        if (!in_array('utilisateur_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        if ($id == $this->session->get('user_id')) {
            die("Vous ne pouvez pas supprimer votre propre compte ici.");
        }
        $this->userModel->delete($id);
        header('Location: ' . BASE_URL . '/admin/users');
        exit;
    }

    public function manageTags() {
        if (!in_array('tag_gerer', $this->session->get('permissions'))) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nom_tag'])) {
            $nom = trim($_POST['nom_tag']);
            
            $slug = $this->generateSlug($nom); 

            $this->tagModel->create([
                'nom' => $nom,
                'slug' => $slug
            ]);
            header('Location: ' . BASE_URL . '/admin/tags');
            exit;
        }
        $tags = $this->tagModel->findAll();
        $this->render('admin/tags.twig', ['tags' => $tags]);
    }

    public function deleteTag(int $id) {
        $this->tagModel->delete($id);
        header('Location: ' . BASE_URL . '/admin/tags');
        exit;
    }
}