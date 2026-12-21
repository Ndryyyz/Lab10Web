<?php
// api/barang.php - REST API data barang (Praktikum 12)
// GET (publik) | POST, PUT/PATCH, DELETE (wajib login + token CSRF)
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const KATEGORI = ['Elektronik', 'Komputer', 'Hand & Fingers'];

function kirim(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function wajibLogin(): void
{
    if (!isset($_SESSION['user'])) {
        kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
}

function cekCsrf(): void
{
    $kirim = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $asli  = $_SESSION['csrf_token'] ?? '';
    if ($asli === '' || !hash_equals($asli, $kirim)) {
        kirim(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

// Baca dan validasi body JSON -> array siap simpan, atau kirim 400
function bacaBarang(): array
{
    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in)) {
        kirim(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    $nama     = trim((string)($in['nama'] ?? ''));
    $kategori = trim((string)($in['kategori'] ?? ''));
    $angka    = [];
    foreach (['harga_beli', 'harga_jual', 'stok'] as $k) {
        $v = $in[$k] ?? null;
        if (is_string($v)) {
            $v = trim($v);
        }
        if ((!is_int($v) || $v < 0) && !(is_string($v) && ctype_digit($v))) {
            kirim(400, ['success' => false, 'message' => 'Harga dan stok harus berupa angka bulat >= 0']);
        }
        $angka[$k] = (int)$v;
    }
    if ($nama === '' || !in_array($kategori, KATEGORI, true)) {
        kirim(400, ['success' => false, 'message' => 'Nama wajib diisi dan kategori harus valid']);
    }
    return ['nama' => $nama, 'kategori' => $kategori] + $angka;
}

function ambilId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
    return $id;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = new Database();

    switch ($method) {
        case 'GET':
            $resp = [
                'success' => true,
                'data'    => $db->getAll('data_barang', 'id_barang'),
                'login'   => isset($_SESSION['user']),
            ];
            if (isset($_SESSION['user'])) {
                if (empty($_SESSION['csrf_token'])) {
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
                $resp['csrf_token'] = $_SESSION['csrf_token'];
            }
            kirim(200, $resp);

        case 'POST':
            wajibLogin();
            cekCsrf();
            $data = bacaBarang();
            if ($db->insert('data_barang', $data)) {
                kirim(201, ['success' => true, 'message' => 'Barang berhasil ditambahkan']);
            }
            kirim(500, ['success' => false, 'message' => 'Gagal menyimpan barang']);

        case 'PUT':
        case 'PATCH':
            wajibLogin();
            cekCsrf();
            $id = ambilId();
            if ($db->getById('data_barang', 'id_barang', $id) === null) {
                kirim(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
            }
            $data = bacaBarang();
            if ($db->update('data_barang', 'id_barang', $id, $data)) {
                kirim(200, ['success' => true, 'message' => 'Barang berhasil diperbarui']);
            }
            kirim(500, ['success' => false, 'message' => 'Gagal memperbarui barang']);

        case 'DELETE':
            wajibLogin();
            cekCsrf();
            $id = ambilId();
            if ($db->getById('data_barang', 'id_barang', $id) === null) {
                kirim(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
            }
            if ($db->delete('data_barang', 'id_barang', $id)) {
                kirim(200, ['success' => true, 'message' => 'Barang berhasil dihapus']);
            }
            kirim(500, ['success' => false, 'message' => 'Gagal menghapus barang']);

        default:
            header('Allow: GET, POST, PUT, PATCH, DELETE');
            kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}
