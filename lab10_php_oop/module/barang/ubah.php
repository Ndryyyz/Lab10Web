<?php
// module/barang/ubah.php - form ubah barang
$kategori = [
    "Elektronik" => "Elektronik",
    "Komputer"   => "Komputer",
    "Hand & Fingers" => "Hand & Fingers",
];

$id    = filter_var($_GET["id"] ?? ($_POST["id"] ?? ""), FILTER_VALIDATE_INT);
$error = "";
$data  = null;

try {
    $db = new Database();
    if ($id !== false && $id !== null) {
        $data = $db->getById("data_barang", "id_barang", $id);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Terjadi kesalahan koneksi database.";
}

if ($data === null && $error === "") {
    echo '<h2>Ubah Barang</h2><div class="pesan error">Data barang tidak ditemukan.</div>';
    return;
}

if ($data !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
    $input = [];
    foreach (["nama", "kategori", "harga_beli", "harga_jual", "stok"] as $k) {
        $input[$k] = trim($_POST[$k] ?? "");
    }
    // tampilkan kembali input pengguna jika validasi gagal
    $data = array_merge($data, $input);

    if ($input["nama"] === "" || !isset($kategori[$input["kategori"]])
        || !ctype_digit($input["harga_beli"]) || !ctype_digit($input["harga_jual"]) || !ctype_digit($input["stok"])) {
        $error = "Nama wajib diisi, kategori harus dipilih, dan harga/stok harus berupa angka bulat >= 0.";
    } else {
        try {
            $ok = $db->update("data_barang", "id_barang", $id, [
                "nama"       => $input["nama"],
                "kategori"   => $input["kategori"],
                "harga_beli" => (int)$input["harga_beli"],
                "harga_jual" => (int)$input["harga_jual"],
                "stok"       => (int)$input["stok"],
            ]);
            if ($ok) {
                header("Location: " . BASE_URL . "/barang/index?pesan=ubah");
                exit;
            }
            $error = "Data gagal diubah.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = "Terjadi kesalahan saat mengubah data.";
        }
    }
}

echo "<h2>Ubah Barang</h2>";
if ($error !== "") {
    echo '<div class="pesan error">' . htmlspecialchars($error) . '</div>';
}
if ($data !== null) {
    $form = new Form(BASE_URL . "/barang/ubah?id=" . (int)$id, "Simpan Perubahan");
    $form->addField("nama", "Nama Barang", "text", [], $data["nama"], true);
    $form->addField("kategori", "Kategori", "select", $kategori, $data["kategori"], true);
    $form->addField("harga_beli", "Harga Beli", "number", [], $data["harga_beli"], true);
    $form->addField("harga_jual", "Harga Jual", "number", [], $data["harga_jual"], true);
    $form->addField("stok", "Stok", "number", [], $data["stok"], true);
    $form->displayForm();
}
