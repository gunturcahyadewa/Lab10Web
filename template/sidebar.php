<aside class="sidebar">
  <div class="brand">Aplikasi Modular</div>
  <div class="brand-sub">Praktikum 10, PHP OOP</div>
  <nav>
    <span class="side-title">Barang</span>
    <a href="<?= BASE_URL ?>/barang/index" class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>">Data barang</a>
    <a href="<?= BASE_URL ?>/barang/tambah" class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>">Tambah barang</a>
  </nav>
</aside>
