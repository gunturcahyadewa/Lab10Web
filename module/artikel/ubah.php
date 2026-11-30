<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikel($id);

if (!$artikel) {
    http_response_code(404);
    echo '<div class="card"><h2>Artikel tidak ditemukan</h2>'
       . '<p><a href="' . BASE_URL . '/artikel/index">Kembali ke daftar artikel</a></p></div>';
    return;
}

$errors = [];
$values = $artikel;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["judul" => trim($_POST["judul"] ?? ""), "isi" => trim($_POST["isi"] ?? "")];

    if ($values["judul"] === "") $errors["judul"] = "Judul wajib diisi.";
    if ($values["isi"] === "")   $errors["isi"]   = "Isi artikel wajib diisi.";

    if (!$errors) {
        if ($db->updateArtikel($id, $values["judul"], $values["isi"])) {
            flash("Perubahan berhasil disimpan.");
            redirect("artikel/index");
        }
        flash("Perubahan gagal disimpan.", "err");
        redirect("artikel/ubah?id=" . $id);
    }
}

$form = new Form("", "Simpan perubahan");
$form->addField("judul", "Judul", "text", [], true);
$form->addField("isi", "Isi artikel", "textarea", [], true);
$form->setValues($values);
$form->setErrors($errors);
?>
<div class="page-head"><h2>Ubah artikel</h2></div>
<div class="card"><?php $form->displayForm(); ?></div>
