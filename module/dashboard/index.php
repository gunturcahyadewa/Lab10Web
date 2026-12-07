<?php
$user = Auth::user();
?>

<div class="dashboard-container">
    <div class="welcome-card">
        <span class="dashboard-label">DASHBOARD</span>

        <h2>
            Selamat Datang,
            <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>!
        </h2>

        <p>Anda berhasil login ke sistem.</p>
    </div>

    <div class="profile-card">
        <h3>Informasi Pengguna</h3>

        <div class="profile-item">
            <span>Nama Lengkap</span>
            <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>
        </div>

        <div class="profile-item">
            <span>Email</span>
            <strong><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></strong>
        </div>

        <div class="profile-item">
            <span>Role</span>
            <strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong>
        </div>

        <a class="logout-button" href="/Lab10Web/auth/logout">
            Logout
        </a>
    </div>
</div>