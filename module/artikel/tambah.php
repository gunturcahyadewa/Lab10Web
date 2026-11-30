<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "") $errors["judul"] = "Judul wajib diisi.";
    if ($isi === "")   $errors["isi"]   = "Isi artikel wajib diisi.";

    if (!$errors) {
        $db = new Database();
        if ($db->insertArtikel($judul, $isi)) {
            flash("Artikel berhasil disimpan.");
            redirect("artikel/index");
        }
        flash("Artikel gagal disimpan.", "err");
        redirect("artikel/tambah");
    }
}

$form = new Form("", "Simpan artikel");
$form->addField("judul", "Judul", "text", [], true);
$form->addField("isi", "Isi artikel", "textarea", [], true);
$form->setValues($_POST);       // data tidak hilang saat ada error
$form->setErrors($errors);
?>
<div class="page-head"><h2>Tambah artikel</h2></div>
<div class="card"><?php $form->displayForm(); ?></div>
