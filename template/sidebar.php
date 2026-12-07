
<aside class="sidebar">
    <div class="brand">Aplikasi Modular</div>
    <div class="brand-sub">Praktikum 11, PHP OOP</div>

    <nav>
        <?php if (Auth::check()): ?>

            <span class="side-title">Menu Utama</span>

            <a href="<?= BASE_URL ?>/dashboard/index"
               class="<?= $routeKey === 'dashboard/index' ? 'active' : '' ?>">
                Dashboard
            </a>

            <span class="side-title">Barang</span>

            <a href="<?= BASE_URL ?>/barang/index"
               class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>">
                Data Barang
            </a>

            <a href="<?= BASE_URL ?>/barang/tambah"
               class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>">
                Tambah Barang
            </a>

            <span class="side-title">Akun</span>

            <a href="<?= BASE_URL ?>/auth/logout">
                Logout
            </a>

        <?php else: ?>

            <span class="side-title">Akun Pengguna</span>

            <a href="<?= BASE_URL ?>/auth/login"
               class="<?= $routeKey === 'auth/login' ? 'active' : '' ?>">
                Login
            </a>

            <a href="<?= BASE_URL ?>/auth/register"
               class="<?= $routeKey === 'auth/register' ? 'active' : '' ?>">
                Registrasi
            </a>

        <?php endif; ?>
    </nav>
</aside>
