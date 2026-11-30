<?php
$errors = [];
$kategoriList = ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = trim($_POST["nama"] ?? "");
    $kategori  = $_POST["kategori"] ?? "";
    $hargaJual = $_POST["harga_jual"] ?? "";
    $hargaBeli = $_POST["harga_beli"] ?? "";
    $stok      = $_POST["stok"] ?? "";

    if ($nama === "" || mb_strlen($nama) > 30) $errors["nama"] = "Nama wajib diisi, maksimal 30 karakter.";
    if (!isset($kategoriList[$kategori]))      $errors["kategori"] = "Pilih kategori yang tersedia.";
    if (!is_numeric($hargaJual) || $hargaJual < 0) $errors["harga_jual"] = "Harga jual harus berupa angka 0 atau lebih.";
    if (!is_numeric($hargaBeli) || $hargaBeli < 0) $errors["harga_beli"] = "Harga beli harus berupa angka 0 atau lebih.";
    if (filter_var($stok, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) {
        $errors["stok"] = "Stok harus berupa bilangan bulat 0 atau lebih.";
    }

    $gambar = null;
    if (!$errors) {
        $up = Upload::simpan($_FILES["file_gambar"] ?? null);
        if ($up["error"]) $errors["file_gambar"] = $up["error"];
        else $gambar = $up["path"];
    }

    if (!$errors) {
        $db = new Database();
        if ($db->insertBarang($nama, $kategori, $hargaJual, $hargaBeli, (int)$stok, $gambar)) {
            flash("Barang berhasil disimpan.");
            redirect("barang/index");
        }
        Upload::hapus($gambar);
        flash("Barang gagal disimpan.", "err");
        redirect("barang/tambah");
    }
}

$form = new Form("", "Simpan barang");
$form->addField("nama", "Nama barang", "text", [], true);
$form->addField("kategori", "Kategori", "select", $kategoriList, true);
$form->addField("harga_jual", "Harga jual", "number", [], true);
$form->addField("harga_beli", "Harga beli", "number", [], true);
$form->addField("stok", "Stok", "number", [], true);
$form->addField("file_gambar", "Gambar (opsional)", "file");
$form->setValues($_POST);       // data tidak hilang saat ada error
$form->setErrors($errors);
?>
<div class="page-head"><h2>Tambah barang</h2></div>
<div class="card"><?php $form->displayForm(); ?></div>
