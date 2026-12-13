# Panduan Langkah demi Langkah: Jurnal Saku Widiya

Aplikasi pencatatan pengeluaran mahasiswa dengan CodeIgniter 3, Bootstrap 5, dan MySQL.
Ikuti urutannya dari Langkah 0 sampai 10. Setiap langkah sudah disesuaikan dengan ketentuan UAS.

---

## Langkah 0: Siapkan alat

1. **XAMPP** (Apache + MySQL + PHP). Disarankan versi dengan **PHP 8.1**, karena paling aman untuk CodeIgniter 3.
2. **CodeIgniter 3.1.13**: unduh dari https://codeigniter.com/download (pilih *CodeIgniter 3*).
3. **VS Code** sebagai editor kode.
4. **Git** dan akun **GitHub** untuk pengumpulan.

Nyalakan **Apache** dan **MySQL** dari XAMPP Control Panel.

---

## Langkah 1: Buat database (Tahap 2: Perancangan)

1. Buka `http://localhost/phpmyadmin`.
2. Klik tab **Import**, pilih file `database/db_pengeluaran.sql`, lalu klik **Go/Kirim**.
3. File ini otomatis membuat database `db_pengeluaran`, tabel `pengeluaran`, dan 15 data contoh.

**Struktur tabel `pengeluaran`:**

| Kolom          | Tipe                | Keterangan                       |
|----------------|---------------------|----------------------------------|
| id_pengeluaran | INT UNSIGNED, PK, AI | Primary key                     |
| tanggal        | DATE                | Tanggal pengeluaran              |
| kategori       | VARCHAR(50)         | Makan & Minum, Transportasi, dll |
| keterangan     | VARCHAR(255)        | Deskripsi singkat                |
| nominal        | INT UNSIGNED        | Jumlah uang (Rupiah)             |
| created_at     | TIMESTAMP           | Diisi otomatis saat data dibuat  |
| updated_at     | TIMESTAMP           | Diisi otomatis saat data diubah  |

---

## Langkah 2: Pasang CodeIgniter 3

1. Ekstrak zip CodeIgniter ke `C:\xampp\htdocs\`.
2. Ganti nama foldernya sesuai format pengumpulan, misalnya:
   `240631100082_Rendi_PengeluaranMahasiswa`
3. Buka `http://localhost/240631100082_Rendi_PengeluaranMahasiswa/`.
   Jika muncul halaman *Welcome to CodeIgniter!*, instalasi berhasil.

> Di panduan ini, nama folder tersebut ditulis sebagai **`NAMA_FOLDER`**.

---

## Langkah 3: Konfigurasi CodeIgniter

Edit file-file berikut di dalam `application/config/`.

### a. `config.php`
```php
$config['base_url']   = 'http://localhost/NAMA_FOLDER/';
$config['index_page'] = '';   // dikosongkan karena kita pakai .htaccess
```

### b. `database.php`
```php
$db['default'] = array(
	'dsn'      => '',
	'hostname' => 'localhost',
	'username' => 'root',
	'password' => '',              // XAMPP default: kosong
	'database' => 'db_pengeluaran',
	'dbdriver' => 'mysqli',
	// ... baris lain biarkan seperti aslinya
);
```

### c. `autoload.php`
```php
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['helper']    = array('url', 'form', 'format');
```
`format` adalah helper buatan sendiri (`format_helper.php`) untuk menampilkan Rupiah dan tanggal Indonesia.

### d. `routes.php`
```php
$route['default_controller'] = 'home';
```

---

## Langkah 4: Salin file proyek

Salin isi folder proyek ini ke `NAMA_FOLDER`. Struktur akhirnya:

```
NAMA_FOLDER/
├── .htaccess                         ← menghilangkan index.php dari URL
├── index.php                         (bawaan CI3)
├── system/                           (bawaan CI3)
├── assets/
│   ├── css/style.css                 ← gaya editorial (warna, font, animasi)
│   └── js/main.js                    ← animasi scroll + modal hapus
├── database/db_pengeluaran.sql
└── application/
    ├── controllers/
    │   ├── Home.php                  ← landing page
    │   └── Pengeluaran.php           ← CRUD
    ├── models/
    │   └── Pengeluaran_model.php     ← semua query database
    ├── helpers/
    │   └── format_helper.php         ← rupiah(), tanggal_indo()
    └── views/
        ├── templates/header.php      ← <head>, navbar, pesan sukses
        ├── templates/footer.php      ← kolofon + script
        ├── home/index.php            ← landing page editorial
        └── pengeluaran/
            ├── index.php             ← tabel daftar + modal hapus
            └── form.php              ← form tambah & edit
```

> Hapus `application/controllers/Welcome.php` dan `application/views/welcome_message.php` bawaan CI3 karena tidak dipakai.

Pelajari file dengan urutan **helper → model → controller → view**.
Urutan ini sama dengan alur data aplikasi, jadi lebih mudah dijelaskan saat demo.

---

## Langkah 5: Pahami alur MVC (untuk demonstrasi)

Contoh ketika pengguna membuka `http://localhost/NAMA_FOLDER/pengeluaran`:

```
Browser ──► Controller Pengeluaran::index()
                │  minta data
                ▼
            Model Pengeluaran_model::get_all()  ──► MySQL (SELECT ... ORDER BY tanggal DESC)
                │  kembalikan hasil
                ▼
            Controller mengirim $data ke View
                │
                ▼
            View pengeluaran/index.php menampilkan tabel Bootstrap ──► Browser
```

| URL                           | Method controller | Operasi CRUD |
|-------------------------------|-------------------|--------------|
| `/` (home)                    | `Home::index`     | Read (ringkasan) |
| `/pengeluaran`                | `index`           | Read         |
| `/pengeluaran/tambah`         | `tambah`          | Create       |
| `/pengeluaran/edit/5`         | `edit(5)`         | Update       |
| `/pengeluaran/hapus/5` (POST) | `hapus(5)`        | Delete       |

**Cara memenuhi fitur wajib:**
- **Validasi:** `form_validation->set_rules(..., 'required')` di `_aturan_validasi()`.
- **Pesan berhasil:** `session->set_flashdata('sukses', ...)`, ditampilkan di `header.php`.
- **Konfirmasi hapus:** modal Bootstrap `#modalHapus`. Data baru terhapus setelah tombol *Ya, hapus* ditekan (lewat POST).
- **Responsif:** grid Bootstrap (`row`, `col-md-*`, `col-lg-*`) dan `.table-responsive`.

---

## Langkah 6: Jalankan aplikasi

Buka `http://localhost/NAMA_FOLDER/`. Halaman utama bergaya majalah akan tampil dengan angka ringkasan dari database.

---

## Langkah 7: Uji semua fitur (Tahap 4: Pengujian)

Centang satu per satu, lalu ambil tangkapan layar untuk dokumentasi:

- [ ] Halaman utama tampil dan angka ringkasan sesuai database
- [ ] Halaman Buku Catatan menampilkan 15 data contoh
- [ ] Filter kategori (klik chip "Akademik", dll.) berfungsi
- [ ] Tambah data valid, lalu muncul pesan "berhasil ditambahkan"
- [ ] Kirim form kosong, lalu muncul pesan error merah per kolom
- [ ] Isi nominal `0` atau huruf, lalu ditolak
- [ ] Ubah data, lalu muncul pesan "berhasil diubah" dan isinya berubah
- [ ] Klik Hapus, muncul modal; klik *Batal*, data tetap ada
- [ ] Klik Hapus, lalu *Ya, hapus*, muncul pesan "berhasil dihapus"
- [ ] Buka `/pengeluaran/edit/9999`, muncul halaman 404
- [ ] Cek tampilan di HP (atau DevTools → *Toggle device toolbar*)
- [ ] Data benar-benar berubah di phpMyAdmin

---

## Langkah 8: Ekspor database terbaru

phpMyAdmin → pilih `db_pengeluaran` → tab **Export** → **Go**.
Simpan menimpa `database/db_pengeluaran.sql`.

---

## Langkah 9: Dokumentasi & video demo

**Dokumentasi singkat** (Word/PDF) berisi:
1. Deskripsi masalah: mahasiswa sering tidak tahu ke mana uang sakunya habis.
2. Tujuan aplikasi.
3. Daftar fitur (lihat Langkah 5).
4. Struktur tabel (lihat Langkah 1).
5. Tangkapan layar: beranda, daftar, form tambah, form edit, error validasi, modal hapus, pesan sukses.

**Video 3–5 menit**, contoh urutan:
| Waktu     | Isi |
|-----------|-----|
| 0:00–0:30 | Perkenalan diri, nama aplikasi, masalah yang diselesaikan |
| 0:30–1:00 | Struktur tabel di phpMyAdmin |
| 1:00–2:30 | Demo: beranda → daftar → tambah (termasuk validasi gagal) → ubah → hapus |
| 2:30–4:00 | Buka VS Code: jelaskan alur controller → model → view untuk fitur tambah |
| 4:00–4:30 | Tunjukkan tampilan responsif di mode HP, lalu penutup |

---

## Langkah 10: Unggah ke GitHub & kumpulkan

```bash
cd C:\xampp\htdocs\NAMA_FOLDER
git init
git add .
git commit -m "UAS Pemrograman CMS - Jurnal Saku Widiya"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA_FOLDER.git
git push -u origin main
```
Pastikan README.md, folder `database/`, dokumentasi, dan link video ikut terunggah.
Lalu kumpulkan link repositori di LMS.

---

## Jika ada masalah

| Masalah | Solusi |
|---------|--------|
| **404 Not Found** saat membuka `/pengeluaran` | Pastikan file `.htaccess` ada di folder utama, dan `mod_rewrite` aktif di Apache (XAMPP biasanya sudah aktif). Atau coba `.../index.php/pengeluaran`. |
| **Database error / Unable to connect** | Cek nama database, username, dan password di `database.php`. Pastikan MySQL menyala. |
| **Muncul pesan "Deprecated: Creation of dynamic property..."** | Itu karena PHP 8.2+ dengan CI3. Pakai XAMPP PHP 8.1, atau di `index.php` ubah `define('ENVIRONMENT', 'production');` untuk menyembunyikan peringatan. |
| **Tampilan polos tanpa warna** | Cek `base_url` di `config.php`, harus diakhiri `/` dan sama dengan nama folder. |
| **Font tidak berubah** | Font diambil dari Google Fonts, jadi butuh koneksi internet. |
