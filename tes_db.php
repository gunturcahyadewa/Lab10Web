<?php
// 5.3 Menguji koneksi database
require_once __DIR__ . '/class/Database.php';

$ok = false;
try {
    $db = new Database();
    $pesan = "Koneksi database berhasil.";
    $ok = true;
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tes Koneksi</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="lab">
<h2>Tes Koneksi Database</h2>
<div class="alert <?= $ok ? 'ok' : 'err' ?>"><?= htmlspecialchars($pesan) ?></div>
</main></body></html>
