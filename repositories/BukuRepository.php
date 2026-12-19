<?php

require_once __DIR__ . '/../config/Database.php';

class BukuRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
    }

    // Tambah data buku baru (Create)
    public function create(array $data): int
    {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok)
                VALUES (:judul, :penulis, :penerbit, :tahun_terbit, :stok)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':penerbit' => $data['penerbit'],
            ':tahun_terbit' => (int) $data['tahun_terbit'],
            ':stok' => (int) $data['stok'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Ambil semua data buku (Read all)
    public function findAll(): array
    {
        $sql = "SELECT id, judul, penulis, penerbit, tahun_terbit, stok, created_at
                FROM buku
                ORDER BY id DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Ambil 1 data buku berdasarkan id (Read one)
    public function findById(int $id): ?array
    {
        $sql = "SELECT id, judul, penulis, penerbit, tahun_terbit, stok, created_at
                FROM buku
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // Ubah data buku berdasarkan id (Update)
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE buku
                SET judul = :judul,
                    penulis = :penulis,
                    penerbit = :penerbit,
                    tahun_terbit = :tahun_terbit,
                    stok = :stok
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':penerbit' => $data['penerbit'],
            ':tahun_terbit' => (int) $data['tahun_terbit'],
            ':stok' => (int) $data['stok'],
        ]);
    }

    // Hapus data buku berdasarkan id (Delete)
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM buku WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}