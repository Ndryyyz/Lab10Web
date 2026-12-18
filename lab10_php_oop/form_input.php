<?php
// Latihan 2 - Pengembangan Form (semua tipe input)
require_once __DIR__ . '/class/Form.php';

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "text", [], "", true);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], "", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Cikarang");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($hasil !== null): ?>
    <h3>Data yang diterima</h3>
    <ul>
    <?php foreach ($hasil as $k => $v): ?>
        <li><strong><?= htmlspecialchars($k) ?></strong>:
            <?= htmlspecialchars(is_array($v) ? implode(", ", $v) : $v) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>
