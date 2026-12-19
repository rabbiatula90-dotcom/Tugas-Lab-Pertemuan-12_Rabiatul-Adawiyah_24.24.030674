
<?php

require_once __DIR__ . '/../../repositories/BukuRepository.php';

class Buku
{
    private BukuRepository $repository;

    public function __construct()
    {
        $this->repository = new BukuRepository();
    }

    // Menampilkan semua data buku
    public function semua()
    {
        return $this->repository->findAll();
    }

    // Menampilkan satu buku berdasarkan ID
    public function cari($id)
    {
        return $this->repository->findById((int) $id);
    }

    // Menambahkan buku baru
    public function tambah($data)
    {
        return $this->repository->create($data);
    }

    // Mengubah data buku
    public function ubah($id, $data)
    {
        return $this->repository->update((int) $id, $data);
    }

    // Menghapus data buku
    public function hapus($id)
    {
        return $this->repository->delete((int) $id);
    }
}
