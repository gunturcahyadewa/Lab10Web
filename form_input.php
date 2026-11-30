<?php
// 4.2 Menggunakan class Form + Latihan 2 (date, required, default, tampil POST)
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea");

// Nilai default saat halaman pertama dibuka; setelah submit, isi ulang dari POST
$form->setValues($_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : ["agama" => "Islam"]);

function tampil($v) { return htmlspecialchars(is_array($v) ? implode(", ", $v) : (string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="lab">
<h2>Form Input Mahasiswa</h2>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
<div class="card">
  <h3>Data yang diterima</h3>
  <table class="data">
    <?php foreach ($_POST as $k => $v): ?>
      <?php if ($k === "pass") $v = str_repeat("•", strlen($v)); ?>
      <tr><th><?= tampil($k) ?></th><td><?= tampil($v) ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
<?php endif; ?>

<div class="card"><?php $form->displayForm(); ?></div>
</main></body></html>
