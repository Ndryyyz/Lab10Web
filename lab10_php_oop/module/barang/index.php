<?php
// module/barang/index.php - daftar data barang
$pesan = $_GET["pesan"] ?? "";
$daftarPesan = [
    "tambah" => "Data barang berhasil ditambahkan.",
    "ubah"   => "Data barang berhasil diubah.",
    "hapus"  => "Data barang berhasil dihapus.",
];

echo "<h2>Daftar Barang</h2>";
if (isset($daftarPesan[$pesan])) {
    echo '<div class="pesan">' . htmlspecialchars($daftarPesan[$pesan]) . '</div>';
}

try {
    $db   = new Database();
    $data = $db->getAll("data_barang", "id_barang");
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="pesan error">Tidak dapat mengambil data. Periksa config.php dan service MySQL.</div>';
    $data = [];
}
?>
<p><a href="<?= BASE_URL ?>/barang/tambah">+ Tambah Barang</a></p>
<table class="data">
    <tr>
        <th>No</th><th>Nama</th><th>Kategori</th>
        <th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php if (count($data) === 0): ?>
        <tr><td colspan="7">Belum ada data barang.</td></tr>
    <?php endif; ?>
    <?php foreach ($data as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row["nama"]) ?></td>
            <td><?= htmlspecialchars($row["kategori"]) ?></td>
            <td>Rp <?= number_format($row["harga_beli"], 0, ",", ".") ?></td>
            <td>Rp <?= number_format($row["harga_jual"], 0, ",", ".") ?></td>
            <td><?= (int)$row["stok"] ?></td>
            <td>
                <a href="<?= BASE_URL ?>/barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a>
                <form method="post" action="<?= BASE_URL ?>/barang/hapus" style="display:inline"
                      onsubmit="return confirm('Yakin hapus barang ini?');">
                    <input type="hidden" name="id" value="<?= (int)$row["id_barang"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
