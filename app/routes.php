<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/contact', [HomeController::class, 'contact']);
$router->post('/contact', [HomeController::class, 'contact']);

$router->get('/posts', [PostController::class, 'index']);
$router->get('/post/{id}', [PostController::class, 'show']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'processLogin']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'processRegister']);

$router->get('/admin', [AdminController::class, 'dashboard']);

$router->get('/admin/posts/create', [AdminController::class, 'createPost']);
$router->post('/admin/posts/create', [AdminController::class, 'storePost']);

$router->get('/admin/posts/delete/{id}', [AdminController::class, 'deletePost']);

$router->get('/admin/posts/edit/{id}', [AdminController::class, 'editPost']);
$router->post('/admin/posts/update/{id}', [AdminController::class, 'updatePost']);

$router->get('/admin/comments', [AdminController::class, 'manageComments']);
$router->get('/admin/comments/approve/{id}', [AdminController::class, 'approveComment']);
$router->get('/admin/comments/delete/{id}', [AdminController::class, 'deleteComment']);

$router->get('/admin/users', [AdminController::class, 'manageUsers']);
$router->get('/admin/users/delete/{id}', [AdminController::class, 'deleteUser']);

$router->get('/admin/posts', [AdminController::class, 'managePosts']);

$router->get('/post/{id}', [PostController::class, 'show']);

$router->post('/post/{id}/comment', [PostController::class, 'addComment']);

$router->get('/admin/tags', [AdminController::class, 'manageTags']);
$router->post('/admin/tags', [AdminController::class, 'manageTags']);
$router->get('/admin/tags/delete/{id}', [AdminController::class, 'deleteTag']);

return $router;