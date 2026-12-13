# Jurnal Saku Widiya — Aplikasi Pencatatan Pengeluaran Mahasiswa

Aplikasi web untuk mencatat pengeluaran harian mahasiswa (tanggal, kategori, keterangan, nominal),
lengkap dengan ringkasan bulanan, infografik per kategori, dan filter kategori. Tampilan dibuat
dengan gaya editorial majalah.

Proyek UAS **Pemrograman CMS** — Program Studi Pendidikan Informatika, Universitas Trunodjoyo Madura,
Gasal 2026/2027.

| | |
|---|---|
| Nama | Mila Widiya Fitri |
| NIM | 240631100076 |
| Kelas | _(5C)_ |
| Dosen | _(Krisna Raditya Pratama, M.pd.)_ |
| Tema | (d) Aplikasi Pencatatan Pengeluaran Mahasiswa |

**Repositori:** https://github.com/milawidiya076-sys/UAS-CMS-240631100076-MILA-WIDIYA-FITRI/edit/main/README.md

**Halaman Aplikasi:**
<img width="1920" height="1080" alt="Screenshot 2026-12-13 232307" src="https://github.com/user-attachments/assets/0fce96f9-3aed-4638-ac7f-2759b5461a9d" />


## Teknologi

- **CodeIgniter 3** (3.1.13) — pola MVC
- **PHP** 8.1 (diuji di XAMPP)
- **MySQL / MariaDB** (lewat XAMPP / phpMyAdmin)
- **Bootstrap 5.3** (CDN)
- Font dari Google Fonts: **Fraunces** (judul), **Newsreader** (isi), **IBM Plex Mono** (angka & label)

## Fitur

**Halaman utama (landing page)**

- Nama aplikasi dan pengantar singkat bergaya artikel majalah
- Kartu ringkasan: total pengeluaran **bulan ini**, jumlah catatan, dan kategori **paling boros bulan ini**
- Infografik *Anatomi Pengeluaran*: porsi tiap kategori dari seluruh catatan
- Tiga catatan terbaru
- Animasi saat halaman di-scroll (elemen muncul perlahan, angka berhitung naik, batang infografik memanjang)

**Pengelolaan pengeluaran (CRUD)**

- **Create** — form tambah pengeluaran
- **Read** — daftar pengeluaran dari database, total nominal, jumlah catatan, dan filter per kategori
- **Update** — form ubah dengan data lama terisi otomatis
- **Delete** — modal konfirmasi sebelum menghapus (hapus hanya lewat POST)
- Validasi server: semua kolom wajib diisi, kategori harus dari daftar, nominal berupa angka bulat lebih dari 0
- Pesan error di bawah setiap kolom yang salah
- Pesan sukses setelah tambah, ubah, dan hapus (flashdata)
- Kategori: Makan & Minum, Transportasi, Kos & Tagihan, Akademik, Hiburan, Lainnya
- Format Rupiah (`Rp 15.000`) dan tanggal Indonesia (`12 Desember 2026`)
- Halaman 404 jika data yang diubah tidak ditemukan
- Tampilan responsif (laptop & ponsel)

## Struktur Folder (bagian yang dibuat)

```
application/
├── config/
│   ├── autoload.php              # memuat database, session, form_validation, helper url/form/format
│   ├── config.php                # base_url, index_page kosong
│   ├── database.php              # koneksi ke db_pengeluaran
│   └── routes.php                # default_controller = home
├── controllers/
│   ├── Home.php                  # halaman utama (landing page)
│   └── Pengeluaran.php           # CRUD pengeluaran
├── helpers/
│   └── format_helper.php         # rupiah(), tanggal_indo(), bulan_indo()
├── models/
│   └── Pengeluaran_model.php     # semua query ke tabel pengeluaran
└── views/
    ├── templates/header.php, footer.php
    ├── home/index.php
    └── pengeluaran/index.php, form.php
assets/
├── css/style.css                 # warna, font, animasi scroll
└── js/main.js                    # animasi scroll, angka berhitung, modal hapus
database/
└── db_pengeluaran.sql            # tabel pengeluaran + data contoh
.htaccess                         # menghilangkan index.php dari URL
system/                           # inti CodeIgniter 3 (tidak diubah)
index.php
```

## Struktur Tabel `pengeluaran`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id_pengeluaran | INT UNSIGNED, PK, AUTO_INCREMENT | Primary key |
| tanggal | DATE | Tanggal pengeluaran |
| kategori | VARCHAR(50) | Kategori pengeluaran |
| keterangan | VARCHAR(255) | Deskripsi singkat |
| nominal | INT UNSIGNED | Jumlah uang (Rupiah) |
| created_at | TIMESTAMP | Diisi otomatis saat data dibuat |
| updated_at | TIMESTAMP | Diisi otomatis saat data diubah |

## Instalasi

1. **Unduh repositori ini** (tombol *Code → Download ZIP*, atau `git clone`), lalu ekstrak.
2. **Ganti nama foldernya menjadi `Pengeluaran`** dan pindahkan ke folder `htdocs` XAMPP:
   - Windows: `C:\xampp\htdocs\Pengeluaran`
3. **Jalankan Apache dan MySQL** dari XAMPP.
4. **Import database**: buka <http://localhost/phpmyadmin> → tab **Import** → pilih
   `database/db_pengeluaran.sql` → **Go**. Database `db_pengeluaran` beserta tabel `pengeluaran`
   dan data contohnya akan terbuat.
5. **Cek koneksi** di `application/config/database.php` (default XAMPP: `root`, password kosong).
6. **Buka** <http://localhost/Pengeluaran/>.

> Jika nama folder bukan `Pengeluaran`, ubah `$config['base_url']` di `application/config/config.php`.
> Bootstrap dan font dimuat dari CDN, jadi komputer perlu terhubung ke internet.

### URL penting

| Halaman | URL |
|---|---|
| Beranda | `http://localhost/Pengeluaran/` |
| Buku catatan (daftar) | `http://localhost/Pengeluaran/pengeluaran` |
| Filter kategori | `http://localhost/Pengeluaran/pengeluaran?kategori=Akademik` |
| Tambah pengeluaran | `http://localhost/Pengeluaran/pengeluaran/tambah` |
| Ubah pengeluaran | `http://localhost/Pengeluaran/pengeluaran/edit/{id}` |

## Alur Aplikasi (MVC)

```
Pengguna klik → Controller → Model → Database (MySQL)
                    ↓
                  View → tampil di browser
```

- **Controller** menerima permintaan pengguna dan mengatur alurnya.
- **Model** mengambil dan menyimpan data di database.
- **View** menampilkan hasilnya dengan Bootstrap.

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Buka halaman utama | Ringkasan bulan ini, infografik, dan catatan terbaru tampil sesuai database |
| 2 | Buka Buku Catatan | Semua data tampil di tabel beserta total dan jumlah catatan |
| 3 | Pilih filter kategori (mis. Akademik) | Hanya data kategori tersebut yang tampil, total ikut menyesuaikan |
| 4 | Tambah pengeluaran dengan data lengkap | Tersimpan, muncul pesan "berhasil ditambahkan" |
| 5 | Tambah pengeluaran dengan form kosong | Pesan error muncul di setiap kolom wajib |
| 6 | Isi nominal `0` atau huruf | Ditolak dengan pesan "Nominal harus lebih dari 0" / "harus berupa angka bulat" |
| 7 | Ubah data pengeluaran | Data lama terisi otomatis, perubahan tersimpan, muncul pesan "berhasil diubah" |
| 8 | Hapus data lalu pilih **Batal** | Modal tertutup, data tetap ada |
| 9 | Hapus data lalu pilih **Ya, hapus** | Data terhapus, muncul pesan "berhasil dihapus" |
| 10 | Buka `/pengeluaran/edit/9999` | Muncul halaman 404 |
| 11 | Tambah data bulan berjalan | Kartu "Bulan Ini" dan "Paling Boros" di beranda ikut berubah |
| 12 | Buka di ukuran layar ponsel | Menu menjadi tombol, tabel bisa digeser ke samping |

## Sumber & Bantuan

- Framework: CodeIgniter 3 (British Columbia Institute of Technology, lisensi MIT)
- Tampilan: Bootstrap 5.3 (lisensi MIT); font Fraunces, Newsreader, dan IBM Plex Mono (Google Fonts, OFL)
- **Bantuan AI**: kerangka kode, desain tampilan, dan dokumentasi disusun dengan bantuan Claude (Anthropic),
  kemudian dipelajari, diuji, dan disesuaikan oleh penulis. Penulis memahami dan dapat menjelaskan
  seluruh alur kode saat demonstrasi.
- Seluruh data di `db_pengeluaran.sql` adalah data contoh (dummy).
