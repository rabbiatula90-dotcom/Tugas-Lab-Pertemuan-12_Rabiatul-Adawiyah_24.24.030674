<?php

require_once __DIR__ . '/../config/Database.php';

$db = (new Database())->getConnection();
$keyword = $_GET['q'] ?? "' OR '1'='1";

// 1. VERSI RENTAN: input ditempel langsung ke perintah SQL
$sqlRentan = "SELECT id, judul, penulis, stok FROM buku WHERE judul = '{$keyword}'";
$stmtRentan = $db->query($sqlRentan);
$hasilRentan = $stmtRentan->fetchAll();

// 2. VERSI AMAN PDO: input dipisah memakai placeholder :judul
$sqlAman = "SELECT id, judul, penulis, stok FROM buku WHERE judul = :judul";
$stmtAman = $db->prepare($sqlAman);
$stmtAman->execute([':judul' => $keyword]);
$hasilAman = $stmtAman->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji SQL Injection</title>
</head>
<body>
    <h2>Uji SQL Injection: Versi Rentan vs Versi PDO Aman</h2>

    <form method="GET">
        <label>Masukkan judul buku / teks uji:</label>
        <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit">Uji</button>
    </form>

    <h3>1. Versi Rentan</h3>
    <p>Perintah SQL: <code><?= htmlspecialchars($sqlRentan) ?></code></p>
    <p>Jumlah data yang keluar: <strong><?= count($hasilRentan) ?></strong></p>
    <pre><?php print_r($hasilRentan); ?></pre>

    <h3>2. Versi Aman (PDO Prepared Statement)</h3>
    <p>Perintah SQL: <code><?= htmlspecialchars($sqlAman) ?></code></p>
    <p>Jumlah data yang keluar: <strong><?= count($hasilAman) ?></strong></p>
    <pre><?php print_r($hasilAman); ?></pre>
</body>
</html>