// assets/js/barang-api.js - Fetch API untuk data barang (Praktikum 12)
const root = document.getElementById('api-barang');
const API_URL = root.dataset.api;
let csrfToken = '';

function rupiah(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function sel(teks) {
    const td = document.createElement('td');
    td.textContent = teks; // textContent: karakter HTML tampil sebagai teks
    return td;
}

async function loadBarang() {
    const tbody = document.getElementById('isi-tabel');
    const status = document.getElementById('status-data');
    status.textContent = 'Memuat data...'; // loading state
    tbody.replaceChildren();

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }
        csrfToken = result.csrf_token || '';

        if (result.data.length === 0) {
            status.textContent = 'Belum ada data barang.'; // empty state
            return;
        }
        status.textContent = '';
        result.data.forEach((b, i) => {
            const tr = document.createElement('tr');
            tr.append(sel(i + 1), sel(b.nama), sel(b.kategori),
                      sel(rupiah(b.harga_beli)), sel(rupiah(b.harga_jual)), sel(b.stok));
            tbody.appendChild(tr);
        });
    } catch (error) { // error state
        status.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.getElementById('form-barang').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = event.target;
    const pesan = document.getElementById('pesan-api');
    const payload = {
        nama: document.getElementById('nama').value.trim(),
        kategori: document.getElementById('kategori').value,
        harga_beli: document.getElementById('harga_beli').value.trim(),
        harga_jual: document.getElementById('harga_jual').value.trim(),
        stok: document.getElementById('stok').value.trim()
    };
    pesan.textContent = 'Mengirim data...';

    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        pesan.textContent = result.message;
        form.reset();
        await loadBarang();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});

document.addEventListener('DOMContentLoaded', loadBarang);
