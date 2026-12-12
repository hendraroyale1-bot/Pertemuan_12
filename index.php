<?php

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/models/BukuModel.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/BukuController.php';

$router = new Router();

// Route GET
$router->get('/', [HomeController::class, 'index']);
$router->get('/buku', [BukuController::class, 'index']);
$router->get('/buku/edit', [BukuController::class, 'edit']);

// Route POST
$router->post('/buku/tambah', [BukuController::class, 'store']);
$router->post('/buku/update', [BukuController::class, 'update']);
$router->post('/buku/hapus', [BukuController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);