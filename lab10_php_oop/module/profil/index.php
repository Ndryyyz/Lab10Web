<?php
// module/profil/index.php - profil dari data session (latihan 4)
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<table class="data" style="width:auto">
    <tr><th>Nama</th><td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    <tr><th>Role</th><td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td></tr>
</table>
<p><a href="<?= BASE_URL ?>/dashboard/index">Kembali ke Dashboard</a></p>
