<?php
// module/auth/login.php - login dengan password_verify() dan session
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            // Cegah session fixation: ID baru setelah status berubah jadi login
            session_regenerate_id(true);

            // Simpan hanya data yang perlu; jangan simpan password/hash
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];

            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            // Pesan umum agar tidak membocorkan apakah email terdaftar
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <div class="pesan error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<form method="post">
    <table>
        <tr><td><label>Email</label></td>
            <td><input type="email" name="email" required></td></tr>
        <tr><td><label>Password</label></td>
            <td><input type="password" name="password" required></td></tr>
        <tr><td></td><td><button type="submit">Login</button></td></tr>
    </table>
</form>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
