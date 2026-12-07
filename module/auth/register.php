
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();

            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            $pesan = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Buat Akun</h2>
        <p class="auth-subtitle">Silakan daftar untuk melanjutkan</p>

        <?php if ($pesan !== ""): ?>
            <div class="message">
                <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="konfirmasi" minlength="8" placeholder="Ulangi password" required>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <p class="auth-link">
            Sudah punya akun?
            <a href="/Lab10Web/auth/login">Login</a>
        </p>
    </div>
</div>
