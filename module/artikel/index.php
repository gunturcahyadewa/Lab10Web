<?php
$db = new Database();
$data = $db->getAllArtikel();
?>
<div class="page-head">
  <h2>Daftar artikel</h2>
  <a class="btn" href="<?= BASE_URL ?>/artikel/tambah">Tambah artikel</a>
</div>

<div class="card">
<?php if (!$data): ?>
  <p class="empty">Belum ada artikel. Klik "Tambah artikel" untuk membuat yang pertama.</p>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <tr><th>Judul</th><th>Isi</th><th>Aksi</th></tr>
    <?php foreach ($data as $row): ?>
    <tr>
      <td><strong><?= e($row["judul"]) ?></strong></td>
      <td><?= e(mb_strimwidth($row["isi"], 0, 90, "...")) ?></td>
      <td class="actions">
        <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
        <form method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?')">
          <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
          <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
<?php endif; ?>
</div>
