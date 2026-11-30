<?php
// Hapus hanya lewat POST supaya tidak terpicu oleh link biasa.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}
$db = new Database();
$ok = $db->deleteArtikel((int)($_POST["id"] ?? 0));
flash($ok ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.", $ok ? "ok" : "err");
redirect("artikel/index");
