<?php
$db = new Database();
$data = $db->getAllBarang();
?>
<div class="page-head">
  <h2>Data barang</h2>
  <a class="btn" href="<?= BASE_URL ?>/barang/tambah">Tambah barang</a>
</div>

<div class="card">
<?php if (!$data): ?>
  <p class="empty">Belum ada barang. Klik "Tambah barang" untuk menambah yang pertama.</p>
<?php else: ?>
  <div class="table-wrap"><table class="data">
    <tr>
      <th>Gambar</th><th>Nama barang</th><th>Kategori</th>
      <th class="num">Harga beli</th><th class="num">Harga jual</th><th class="num">Stok</th><th>Aksi</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
      <td>
        <?php if (!empty($row["gambar"])): ?>
          <img class="thumb" src="<?= BASE_URL ?>/<?= e(ltrim($row["gambar"], "/")) ?>"
               alt="<?= e($row["nama"]) ?>" onerror="this.style.visibility='hidden'">
        <?php endif; ?>
      </td>
      <td><strong><?= e($row["nama"]) ?></strong></td>
      <td><?= e($row["kategori"]) ?></td>
      <td class="num"><?= rupiah($row["harga_beli"]) ?></td>
      <td class="num"><?= rupiah($row["harga_jual"]) ?></td>
      <td class="num"><?= (int)$row["stok"] ?></td>
      <td class="actions">
        <a class="btn btn-ghost btn-sm" href="<?= BASE_URL ?>/barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
        <form method="post" action="<?= BASE_URL ?>/barang/hapus" onsubmit="return confirm('Yakin ingin menghapus data?')">
          <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
          <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
<?php endif; ?>
</div>

<div class="card" id="api-demo" data-url="<?= BASE_URL ?>/api/artikel.php">
  <h3>Tambah barang via API</h3>
  <form id="form-api" novalidate>
    <input name="nama" placeholder="Nama barang">
    <select name="kategori">
      <option>Komputer</option><option>Elektronik</option><option>Hand Phone</option>
    </select>
    <input name="harga_jual" type="number" placeholder="Harga jual">
    <input name="harga_beli" type="number" placeholder="Harga beli">
    <input name="stok" type="number" placeholder="Stok">
    <button class="btn">Simpan</button>
  </form>
  <p id="pesan-api"></p>
  <h3>Daftar barang dari API</h3>
  <div id="daftar-api"></div>
</div>
<script src="<?= BASE_URL ?>/assets/js/artikel-api.js"></script>
