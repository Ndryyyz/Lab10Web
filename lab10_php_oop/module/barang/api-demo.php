<?php
// module/barang/api-demo.php - halaman demo Fetch API (Praktikum 12)
?>
<div id="api-barang" data-api="<?= htmlspecialchars(BASE_URL) ?>/api/barang.php">
    <h2>Daftar Barang dari API (Fetch)</h2>
    <p id="status-data" aria-live="polite">Data akan dimuat...</p>
    <table class="data">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Kategori</th>
                <th>Harga Beli</th><th>Harga Jual</th><th>Stok</th>
            </tr>
        </thead>
        <tbody id="isi-tabel"></tbody>
    </table>

    <h2>Tambah Barang (tanpa reload)</h2>
    <?php if (!Auth::check()): ?>
        <p>Anda harus <a href="<?= BASE_URL ?>/auth/login">login</a> untuk menambah data.</p>
    <?php endif; ?>
    <form id="form-barang">
        <table>
            <tr><td><label for="nama">Nama Barang</label></td><td><input type="text" id="nama" required></td></tr>
            <tr><td><label for="kategori">Kategori</label></td><td>
                <select id="kategori" required>
                    <option>Elektronik</option>
                    <option>Komputer</option>
                    <option>Hand &amp; Fingers</option>
                </select></td></tr>
            <tr><td><label for="harga_beli">Harga Beli</label></td><td><input type="number" id="harga_beli" min="0" required></td></tr>
            <tr><td><label for="harga_jual">Harga Jual</label></td><td><input type="number" id="harga_jual" min="0" required></td></tr>
            <tr><td><label for="stok">Stok</label></td><td><input type="number" id="stok" min="0" required></td></tr>
        </table>
        <button type="submit">Simpan Barang</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</div>
<script src="<?= BASE_URL ?>/assets/js/barang-api.js" defer></script>
