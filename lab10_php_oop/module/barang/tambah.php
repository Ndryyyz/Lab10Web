<?php
// module/barang/tambah.php - form tambah barang (memakai class Form + Database)
$kategori = [
    "Elektronik" => "Elektronik",
    "Komputer"   => "Komputer",
    "Hand & Fingers" => "Hand & Fingers",
];

$error = "";
$old = ["nama" => "", "kategori" => "Elektronik", "harga_beli" => "", "harga_jual" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? "");
    }

    if ($old["nama"] === "" || !isset($kategori[$old["kategori"]])
        || !ctype_digit($old["harga_beli"]) || !ctype_digit($old["harga_jual"]) || !ctype_digit($old["stok"])) {
        $error = "Nama wajib diisi, kategori harus dipilih, dan harga/stok harus berupa angka bulat >= 0.";
    } else {
        try {
            $db = new Database();
            $ok = $db->insert("data_barang", [
                "nama"       => $old["nama"],
                "kategori"   => $old["kategori"],
                "harga_beli" => (int)$old["harga_beli"],
                "harga_jual" => (int)$old["harga_jual"],
                "stok"       => (int)$old["stok"],
            ]);
            if ($ok) {
                header("Location: " . BASE_URL . "/barang/index?pesan=tambah");
                exit;
            }
            $error = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Barang");
$form->addField("nama", "Nama Barang", "text", [], $old["nama"], true);
$form->addField("kategori", "Kategori", "select", $kategori, $old["kategori"], true);
$form->addField("harga_beli", "Harga Beli", "number", [], $old["harga_beli"], true);
$form->addField("harga_jual", "Harga Jual", "number", [], $old["harga_jual"], true);
$form->addField("stok", "Stok", "number", [], $old["stok"], true);
?>
<h2>Tambah Barang</h2>
<?php if ($error !== ""): ?>
    <div class="pesan error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
