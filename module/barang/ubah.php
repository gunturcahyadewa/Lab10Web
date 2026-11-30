<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$barang = $db->getBarang($id);

if (!$barang) {
    http_response_code(404);
    echo '<div class="card"><h2>Barang tidak ditemukan</h2>'
       . '<p><a href="' . BASE_URL . '/barang/index">Kembali ke data barang</a></p></div>';
    return;
}

$errors = [];
$values = $barang;
$kategoriList = ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = [
        "nama"       => trim($_POST["nama"] ?? ""),
        "kategori"   => $_POST["kategori"] ?? "",
        "harga_jual" => $_POST["harga_jual"] ?? "",
        "harga_beli" => $_POST["harga_beli"] ?? "",
        "stok"       => $_POST["stok"] ?? ""
    ];

    if ($values["nama"] === "" || mb_strlen($values["nama"]) > 30) $errors["nama"] = "Nama wajib diisi, maksimal 30 karakter.";
    if (!isset($kategoriList[$values["kategori"]]))  $errors["kategori"] = "Pilih kategori yang tersedia.";
    if (!is_numeric($values["harga_jual"]) || $values["harga_jual"] < 0) $errors["harga_jual"] = "Harga jual harus berupa angka 0 atau lebih.";
    if (!is_numeric($values["harga_beli"]) || $values["harga_beli"] < 0) $errors["harga_beli"] = "Harga beli harus berupa angka 0 atau lebih.";
    if (filter_var($values["stok"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
        $errors["stok"] = "Stok harus berupa bilangan bulat 0 atau lebih.";
    }

    $gambarBaru = null;
    if (!$errors) {
        $up = Upload::simpan($_FILES["file_gambar"] ?? null);
        if ($up["error"]) $errors["file_gambar"] = $up["error"];
        else $gambarBaru = $up["path"];
    }

    if (!$errors) {
        $ok = $db->updateBarang(
            $id, $values["nama"], $values["kategori"], $values["harga_jual"],
            $values["harga_beli"], (int)$values["stok"], $gambarBaru
        );
        if ($ok) {
            if ($gambarBaru !== null) Upload::hapus($barang["gambar"]);   // buang gambar lama
            flash("Perubahan berhasil disimpan.");
            redirect("barang/index");
        }
        Upload::hapus($gambarBaru);
        flash("Perubahan gagal disimpan.", "err");
        redirect("barang/ubah?id=" . $id);
    }
}

$form = new Form("", "Simpan perubahan");
$form->addField("nama", "Nama barang", "text", [], true);
$form->addField("kategori", "Kategori", "select", $kategoriList, true);
$form->addField("harga_jual", "Harga jual", "number", [], true);
$form->addField("harga_beli", "Harga beli", "number", [], true);
$form->addField("stok", "Stok", "number", [], true);
$form->addField("file_gambar", "Ganti gambar (opsional)", "file");
$form->setValues($values);
$form->setErrors($errors);
?>
<div class="page-head"><h2>Ubah barang</h2></div>
<div class="card">
  <?php if (!empty($barang["gambar"])): ?>
  <div class="current">
    <img src="<?= BASE_URL ?>/<?= e(ltrim($barang["gambar"], "/")) ?>" alt="<?= e($barang["nama"]) ?>"
         onerror="this.style.visibility='hidden'">
    <span>Gambar saat ini. Kosongkan kolom gambar jika tidak ingin menggantinya.</span>
  </div>
  <?php endif; ?>
  <?php $form->displayForm(); ?>
</div>
