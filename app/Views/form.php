
<?php
$nilai = fn($kolom) => htmlspecialchars(
    (string) ($data[$kolom] ?? ''),
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judulHalaman) ?></title>
</head>
<body>

    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <form action="<?= htmlspecialchars($action) ?>" method="POST">

        <?php if (!empty($data['id'])): ?>
            <input type="hidden" name="id"
                   value="<?= (int) $data['id'] ?>">
        <?php endif; ?>

        <label>Judul Buku:</label><br>
        <input type="text" name="judul"
               value="<?= $nilai('judul') ?>" required>
        <br><br>

        <label>Penulis:</label><br>
        <input type="text" name="penulis"
               value="<?= $nilai('penulis') ?>" required>
        <br><br>

        <label>Penerbit:</label><br>
        <input type="text" name="penerbit"
               value="<?= $nilai('penerbit') ?>" required>
        <br><br>

        <label>Tahun Terbit:</label><br>
        <input type="number" name="tahun_terbit"
               value="<?= $nilai('tahun_terbit') ?>" required>
        <br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok"
               value="<?= $nilai('stok') ?>" min="0" required>
        <br><br>

        <button type="submit">Simpan</button>

    </form>

    <br>

    <a href="<?= BASE_URL ?>/buku">
        Kembali ke Daftar Buku
    </a>

</body>
</html>