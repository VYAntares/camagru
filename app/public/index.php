<?php

declare(strict_types=1);

// Front controller: every page request starts here.

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\EditorController;
use App\Controllers\GalleryController;
use App\Controllers\ImageController;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

define('ROOT', dirname(__DIR__));

require ROOT . '/src/helpers.php';

// Load classes from src/ automatically. App\Core\Router -> src/Core/Router.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = ROOT . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Any unexpected error: log it and show a simple error page.
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) {
        View::render('errors/error', ['code' => 500, 'message' => 'Something went wrong. Please try again later.'], 500);
    }
});

Session::start();

$router = new Router();

// Gallery (public)
$router->get('/', [GalleryController::class, 'index']);
$router->get('/image/{id}', [ImageController::class, 'show']);
$router->post('/image/{id}/like', [ImageController::class, 'like']);
$router->post('/image/{id}/comment', [ImageController::class, 'comment']);
$router->post('/image/{id}/delete', [ImageController::class, 'delete']);

// Account creation and login
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/verify', [AuthController::class, 'verify']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/forgot-password', [AuthController::class, 'showForgot']);
$router->post('/forgot-password', [AuthController::class, 'forgot']);
$router->get('/reset-password', [AuthController::class, 'showReset']);
$router->post('/reset-password', [AuthController::class, 'reset']);

// Account settings (logged in)
$router->get('/account', [AccountController::class, 'index']);
$router->post('/account/profile', [AccountController::class, 'updateProfile']);
$router->post('/account/password', [AccountController::class, 'updatePassword']);
$router->post('/account/notifications', [AccountController::class, 'updateNotifications']);

// Editor (logged in)
$router->get('/editor', [EditorController::class, 'index']);
$router->post('/editor', [EditorController::class, 'create']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
