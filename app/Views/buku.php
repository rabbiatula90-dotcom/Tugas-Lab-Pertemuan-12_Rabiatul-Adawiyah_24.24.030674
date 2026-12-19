
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku Perpustakaan</h1>

    <a href="<?= BASE_URL ?>/buku/tambah">+ Tambah Buku</a>
    <a href="<?= BASE_URL ?>/">Kembali ke Beranda</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($buku as $item): ?>
        <tr>
            <td><?= htmlspecialchars((string) $item['id']) ?></td>
            <td><?= htmlspecialchars($item['judul']) ?></td>
            <td><?= htmlspecialchars($item['penulis']) ?></td>
            <td><?= htmlspecialchars($item['penerbit']) ?></td>
            <td><?= htmlspecialchars((string) $item['tahun_terbit']) ?></td>
            <td><?= htmlspecialchars((string) $item['stok']) ?></td>
            <td>

                <a href="<?= BASE_URL ?>/buku/edit?id=<?= (int) $item['id'] ?>">
                    Edit
                </a>

                <form action="<?= BASE_URL ?>/buku/hapus"
                      method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus buku ini?');">

                    <input type="hidden" name="id"
                           value="<?= (int) $item['id'] ?>">

                    <button type="submit">Hapus</button>

                </form>

            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>