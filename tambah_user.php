<?php
// 6. Integrasi class Form dan Database (+ Latihan 3: baca, insert, delete)
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = ""; $tipe = "ok"; $errors = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int)$_POST["hapus_id"]) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Format email belum valid.";

            if (!$errors) {
                if ($db->insertUser($nama, $email)) {
                    $pesan = "Data berhasil disimpan.";
                    $_POST = [];                       // kosongkan form setelah sukses
                } else {
                    $pesan = "Data gagal disimpan. Email mungkin sudah terdaftar."; $tipe = "err";
                }
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan: " . $e->getMessage(); $tipe = "err"; $users = [];
}

$form = new Form("", "Simpan pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->setValues($_POST);
$form->setErrors($errors);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Pengguna</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="lab">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan): ?><div class="alert <?= $tipe ?>"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>

<div class="card"><?php $form->displayForm(); ?></div>

<div class="card">
  <h3>Daftar pengguna</h3>
  <?php if (!$users): ?><p class="empty">Belum ada pengguna. Isi form di atas untuk menambah.</p>
  <?php else: ?>
  <div class="table-wrap"><table class="data">
    <tr><th>Nama</th><th>Email</th><th></th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u["nama"]) ?></td>
      <td><?= htmlspecialchars($u["email"]) ?></td>
      <td><form method="post" onsubmit="return confirm('Hapus pengguna ini?')">
        <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
        <button class="btn btn-danger btn-sm">Hapus</button></form></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</div>
</main></body></html>
