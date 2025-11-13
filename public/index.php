<?php
// Memanggil file Router dan Controller
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

// Membuat instance Router dan Controller
$router = new Router();
$userController = new UserController();

// ✅ Tambahkan route di sini
// Route untuk menampilkan semua user
$router->add('GET', '/api/v1/users', [$userController, 'index']);

// Route untuk menampilkan user berdasarkan ID
$router->add('GET', '/api/v1/users/(\d+)', [$userController, 'show']);

// Jalankan router
$router->run();
