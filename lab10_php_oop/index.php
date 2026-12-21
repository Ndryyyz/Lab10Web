<?php
// Front controller: semua request masuk lewat file ini.

// Praktikum 11: session harus dimulai paling awal, sebelum ada output apa pun.
session_start();

ob_start(); // supaya header("Location") di modul tetap bisa dipakai setelah template header dicetak

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php"; // Praktikum 11

define("BASE_URL", $config["base_url"]);

$path     = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "barang";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya route di sini yang boleh dimuat
$routes = [
    // CRUD Praktikum 10
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    // Praktikum 11: autentikasi
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    // Praktikum 12: halaman demo Fetch/AJAX
    "barang/api-demo" => __DIR__ . "/module/barang/api-demo.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

// Route yang wajib login (diperiksa di sisi server)
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
];

$routeKey = $module . "/" . $page;

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Route khusus admin (pengayaan role)
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();