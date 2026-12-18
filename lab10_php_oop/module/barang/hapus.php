<?php
// module/barang/hapus.php - hapus barang (hanya lewat POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo '<h2>Hapus Barang</h2><div class="pesan error">Penghapusan harus lewat tombol Hapus pada daftar barang.</div>';
    return;
}

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    echo '<h2>Hapus Barang</h2><div class="pesan error">ID barang tidak valid.</div>';
    return;
}

try {
    $db = new Database();
    $db->delete("data_barang", "id_barang", $id);
    header("Location: " . BASE_URL . "/barang/index?pesan=hapus");
    exit;
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<h2>Hapus Barang</h2><div class="pesan error">Data gagal dihapus.</div>';
}
