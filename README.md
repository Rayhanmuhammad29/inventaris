# Aplikasi Web Inventaris Barang

Aplikasi inventaris berbasis PHP Native, MySQL, dan Bootstrap 5 untuk kebutuhan ujian SIMAGANG.

## Fitur
- Login administrator dan logout dengan session.
- Dashboard berisi ringkasan kondisi barang, grafik batang kondisi tanpa dependensi tambahan, kategori terbanyak, dan pembaruan terakhir.
- Sidebar responsif dengan menu dashboard, data barang, laporan, dan aksi cepat untuk mencatat barang baru.
- Halaman laporan dengan ringkasan kondisi, sebaran kategori/lokasi, cetak, dan ekspor CSV.
- Tambah, lihat, edit, dan hapus data barang.
- Pencarian berdasarkan kode, nama, kategori, dan lokasi.
- Filter kondisi: Baik, Rusak Ringan, Rusak Berat.
- Pagination daftar barang dan ekspor CSV yang mengikuti pencarian/filter aktif.
- Validasi input di sisi server dan browser.
- Prepared statements PDO, password hashing, CSRF token, escaping output, dan regenerasi session ID saat login.
- Cookie sesi HttpOnly, SameSite, dan secure saat aplikasi berjalan melalui HTTPS; logout hanya melalui POST dengan token CSRF.
- Tampilan responsif.

## Persyaratan
- XAMPP (Apache dan MySQL).
- PHP 8.0 atau lebih baru dengan ekstensi PDO MySQL.
- Browser modern.
- Koneksi internet untuk memuat Bootstrap dan Google Fonts dari CDN. Layout tetap dapat dibuka tanpa font eksternal, tetapi Bootstrap memerlukan internet.

## Instalasi di XAMPP
1. Ekstrak folder `aplikasi_inventaris` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql` dari folder aplikasi, lalu klik **Import**.
5. Buka `config/database.php`. Sesuaikan host, nama database, username, dan password MySQL jika berbeda. Konfigurasi default XAMPP: host `localhost`, database `db_inventaris`, user `root`, password kosong.
6. Buka `http://localhost/aplikasi_inventaris/buat_admin.php`.
7. Buat akun administrator. Gunakan username yang mudah diingat dan password minimal 8 karakter.
8. **Penting:** setelah admin berhasil dibuat, hapus file `buat_admin.php` dari folder aplikasi.
9. Buka `http://localhost/aplikasi_inventaris/login.php`, lalu masuk dengan akun yang dibuat.

## Struktur folder
```text
aplikasi_inventaris/
├── assets/
│   ├── images/
│   │   └── logo.png
│   └── style.css
├── barang/
│   ├── edit.php
│   ├── export.php
│   ├── form.php
│   ├── hapus.php
│   ├── index.php
│   └── tambah.php
├── config/
│   └── database.php
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── header.php
│   ├── item_query.php
│   └── session.php
├── database.sql
├── buat_admin.php
├── index.php
├── laporan.php
├── login.php
├── logout.php
└── README.md
```

## Pengujian yang disarankan
1. Login dengan akun admin yang dibuat.
2. Tambahkan barang dengan kode unik, nama, kategori, lokasi, kondisi, dan tanggal pengadaan.
3. Coba tambahkan kode barang yang sama untuk memastikan validasi duplikasi berjalan.
4. Edit data barang dan pastikan perubahan tersimpan.
5. Cari barang menggunakan kode atau nama.
6. Filter barang berdasarkan kondisi.
7. Ekspor hasil pencarian/filter sebagai CSV dan pastikan datanya sesuai.
8. Jika data lebih dari 10, navigasikan halaman daftar.
9. Buka menu **Laporan**, periksa ringkasan kondisi/kategori/lokasi, lalu uji cetak.
10. Hapus satu data dan pastikan data hilang dari daftar.
11. Logout dan coba akses `index.php` langsung; aplikasi seharusnya mengarahkan kembali ke login.

## Catatan pengumpulan
- Folder aplikasi berisi source code, `database.sql`, dan petunjuk instalasi ini.
- Setelah instalasi dan pengujian, buat ZIP dari PowerShell di `C:\xampp\htdocs` dengan perintah:
  ```powershell
  Compress-Archive -Path .\aplikasi_inventaris -DestinationPath .\aplikasi_inventaris.zip -Force
  ```
- Ambil screenshot halaman login, dashboard, daftar barang, form tambah/edit, dan hasil filter setelah aplikasi berjalan, lalu lampirkan bersama ZIP. Jangan sertakan kredensial pribadi atau data inventaris sensitif pada screenshot.
