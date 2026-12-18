<?php
// module/dashboard/index.php - halaman terproteksi (dicek di router)
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<p><a href="<?= BASE_URL ?>/profil/index">Lihat Profil</a></p>
<a href="<?= BASE_URL ?>/auth/logout">Logout</a>
