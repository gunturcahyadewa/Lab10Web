<?php
// Hapus hanya lewat POST supaya tidak terpicu oleh link biasa.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("barang/index");
}
$db = new Database();
$id = (int)($_POST["id"] ?? 0);
$barang = $db->getBarang($id);

if ($barang && $db->deleteBarang($id)) {
    Upload::hapus($barang["gambar"]);
    flash("Barang berhasil dihapus.");
} else {
    flash("Barang gagal dihapus.", "err");
}
redirect("barang/index");
