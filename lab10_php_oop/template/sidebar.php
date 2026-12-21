<nav>
<?php if (Auth::check()): ?>
    <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
    <a href="<?= BASE_URL ?>/profil/index">Profil</a>
    <a href="<?= BASE_URL ?>/barang/index">Daftar Barang</a>
    <a href="<?= BASE_URL ?>/barang/tambah">Tambah Barang</a>
    <a href="<?= BASE_URL ?>/barang/api-demo">Demo API (Fetch)</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="<?= BASE_URL ?>/admin/kelola">Kelola (Admin)</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= BASE_URL ?>/barang/index">Daftar Barang</a>
    <a href="<?= BASE_URL ?>/barang/api-demo">Demo API (Fetch)</a>
    <a href="<?= BASE_URL ?>/auth/login">Login</a>
    <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>
<?php endif; ?>
</nav>