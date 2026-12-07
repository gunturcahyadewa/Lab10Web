
<?php

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            header("Location: /Lab10Web/dashboard/index");
            exit;

        } else {
            $pesan = "Email atau password tidak sesuai.";
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}

?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Selamat Datang</h2>
        <p class="auth-subtitle">Login untuk masuk ke akun Anda</p>

        <?php if ($pesan !== ""): ?>
            <div class="message">
                <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>

        <p class="auth-link">
            Belum punya akun?
            <a href="/Lab10Web/auth/register">Registrasi</a>
        </p>
    </div>
</div>
