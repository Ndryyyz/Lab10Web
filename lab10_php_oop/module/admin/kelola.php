<?php
// module/admin/kelola.php - khusus role admin (latihan 5).
// Pemeriksaan juga dilakukan di router; di sini sebagai lapisan kedua.
Auth::requireRole("admin");
$user = Auth::user();
?>
<h2>Kelola (Khusus Admin)</h2>
<p>Halo, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
   Halaman ini hanya dapat dibuka oleh role <b>admin</b>.</p>
<p><a href="<?= BASE_URL ?>/dashboard/index">Kembali ke Dashboard</a></p>
