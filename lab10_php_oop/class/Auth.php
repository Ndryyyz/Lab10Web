<?php
/**
 * Class Auth - memusatkan pemeriksaan status login dan role.
 * Mengasumsikan session_start() sudah dipanggil oleh index.php
 * dan konstanta BASE_URL sudah didefinisikan (dari config.php).
 */
class Auth
{
    /** Apakah ada pengguna yang sedang login? */
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    /** Data pengguna dari session, atau null jika belum login. */
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    /** Wajib login; jika belum, arahkan ke halaman login. */
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    /** Wajib login dan punya role tertentu; jika tidak, balas 403. */
    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
