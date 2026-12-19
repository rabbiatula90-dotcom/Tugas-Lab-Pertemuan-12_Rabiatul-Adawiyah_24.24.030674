<?php

require_once __DIR__ . '/../repositories/BukuRepository.php';

$repo = new BukuRepository();
$pesan = '';

// Proses saat form tambah data dikirim (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $tahunTerbit = (int) ($_POST['tahun_terbit'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);

    if ($judul !== '' && $penulis !== '' && $penerbit !== '') {
        $repo->create([
            'judul' => $judul,
            'penulis' => $penulis,
            'penerbit' => $penerbit,
            'tahun_terbit' => $tahunTerbit,
            'stok' => $stok,
        ]);

        // Redirect agar tidak dobel simpan saat halaman di-refresh
        header('Location: index.php?status=sukses');
        exit;
    } else {
        $pesan = 'Judul, penulis, dan penerbit wajib diisi.';
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'sukses') {
    $pesan = 'Data buku berhasil ditambahkan!';
}

$daftarBuku = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku - Lab 11</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        input { margin-bottom: 8px; padding: 6px; width: 260px; }
        button { padding: 8px 14px; cursor: pointer; }
        .pesan { margin: 12px 0; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Form Tambah Buku</h2>

    <?php if ($pesan !== ''): ?>
        <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label>Judul:</label><br>
            <input type="text" name="judul" required>
        </div>
        <div>
            <label>Penulis:</label><br>
            <input type="text" name="penulis" required>
        </div>
        <div>
            <label>Penerbit:</label><br>
            <input type="text" name="penerbit" required>
        </div>
        <div>
            <label>Tahun Terbit:</label><br>
            <input type="number" name="tahun_terbit" value="2024" required>
        </div>
        <div>
            <label>Stok:</label><br>
            <input type="number" name="stok" value="1" required>
        </div>
        <button type="submit">Simpan Buku</button>
    </form>

    <hr>

    <h2>Daftar Buku</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $buku): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $buku['id']) ?></td>
                    <td><?= htmlspecialchars($buku['judul']) ?></td>
                    <td><?= htmlspecialchars($buku['penulis']) ?></td>
                    <td><?= htmlspecialchars($buku['penerbit']) ?></td>
                    <td><?= htmlspecialchars((string) $buku['tahun_terbit']) ?></td>
                    <td><?= htmlspecialchars((string) $buku['stok']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>