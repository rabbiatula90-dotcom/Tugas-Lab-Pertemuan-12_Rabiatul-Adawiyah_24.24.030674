
<?php

require_once __DIR__ . '/../Models/Buku.php';

class BukuController
{
    private Buku $model;

    public function __construct()
    {
        $this->model = new Buku();
    }

    // Menampilkan daftar buku
    public function index()
    {
        $buku = $this->model->semua();
        require __DIR__ . '/../Views/buku.php';
    }

    // Menampilkan form tambah buku
    public function tambah()
    {
        $data = [];
        $judulHalaman = 'Tambah Buku';
        $action = BASE_URL . '/buku/tambah';

        require __DIR__ . '/../Views/form.php';
    }

    // Menyimpan buku baru
    public function simpan()
    {
        $this->model->tambah($_POST);

        header('Location: ' . BASE_URL . '/buku');
        exit;
    }

    // Menampilkan form edit
    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = $this->model->cari($id);

        if (!$data) {
            http_response_code(404);
            exit('Buku tidak ditemukan.');
        }

        $judulHalaman = 'Edit Buku';
        $action = BASE_URL . '/buku/edit?id=' . $id;

        require __DIR__ . '/../Views/form.php';
    }

    // Memperbarui data buku
    public function update()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $this->model->ubah($id, $_POST);

        header('Location: ' . BASE_URL . '/buku');
        exit;
    }

    // Menghapus buku
    public function hapus()
    {
        $id = (int) ($_POST['id'] ?? 0);

        $this->model->hapus($id);

        header('Location: ' . BASE_URL . '/buku');
        exit;
    }
}
