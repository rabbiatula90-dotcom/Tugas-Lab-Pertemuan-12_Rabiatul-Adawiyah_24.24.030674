
<?php

// Memanggil file yang dibutuhkan
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../repositories/BukuRepository.php';
require_once __DIR__ . '/../app/Models/Buku.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/BukuController.php';

// Menentukan alamat dasar aplikasi
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));

// Membuat Router
$router = new Router();

// Membuat Controller
$homeController = new HomeController();
$bukuController = new BukuController();

// ==========================
// ROUTE HALAMAN BERANDA
// ==========================

$router->get('/', function () use ($homeController) {
    $homeController->index();
});

// ==========================
// ROUTE DATA BUKU (READ)
// ==========================

$router->get('/buku', function () use ($bukuController) {
    $bukuController->index();
});

// ==========================
// ROUTE TAMBAH BUKU (CREATE)
// ==========================

$router->get('/buku/tambah', function () use ($bukuController) {
    $bukuController->tambah();
});

$router->post('/buku/tambah', function () use ($bukuController) {
    $bukuController->simpan();
});

// ==========================
// ROUTE EDIT BUKU (UPDATE)
// ==========================

$router->get('/buku/edit', function () use ($bukuController) {
    $bukuController->edit();
});

$router->post('/buku/edit', function () use ($bukuController) {
    $bukuController->update();
});

// ==========================
// ROUTE HAPUS BUKU (DELETE)
// ==========================

$router->post('/buku/hapus', function () use ($bukuController) {
    $bukuController->hapus();
});

// Menjalankan Router
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
