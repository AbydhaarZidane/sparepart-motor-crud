# Sparepart Boss

Website manajemen toko sparepart motor berbasis PHP native, MySQL, dan native JavaScript. Proyek ini dibuat untuk tugas EAS mata kuliah Pemrograman Web.

## Fitur

- Landing page: tulisan “Selamat Datang Bos!” dengan tombol Tentang Kami dan Cek Gudang.
- Halaman gudang sparepart.
- CRUD: create, read, update, delete.
- Upload gambar sparepart saat tambah/edit data.
- Validasi upload gambar di sisi PHP dan native JavaScript.
- Search berdasarkan nama sparepart.
- Pagination.
- Tema dark glassmorphism.
- Native JavaScript untuk toggle navbar mobile, preview gambar sebelum upload, preview harga rupiah, konfirmasi hapus, dan efek flash message.
- Prepared statement PDO untuk membantu mencegah SQL injection.
- CSRF token sederhana untuk form tambah, edit, dan hapus.

## Struktur Folder

```text
sparepart-boss/
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── img/
│   │   ├── uploads/
│   │   │   └── .gitkeep
│   │   └── .gitkeep
│   └── js/
│       └── app.js
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── sparepart_motor_eas.sql
│   └── update_tambah_kolom_gambar.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── detail.php
├── edit.php
├── gudang.php
├── hapus.php
├── index.php
├── tambah.php
└── tentang.php
```

## Cara Menjalankan di Laragon

1. Ekstrak folder `sparepart-boss` ke:

   ```text
   C:\laragon\www\sparepart-boss
   ```

2. Buka Laragon, lalu start Apache dan MySQL.

3. Buka phpMyAdmin.

4. Import file SQL berikut:

   ```text
   sparepart-boss/database/sparepart_motor_eas.sql
   ```

5. Cek konfigurasi database di:

   ```text
   config/database.php
   ```

   Default-nya:

   ```php
   $host = '127.0.0.1';
   $dbname = 'sparepart_motor_eas';
   $username = 'root';
   $password = '';
   ```

6. Buka website melalui browser:

   ```text
   http://localhost/sparepart-boss/
   ```

   Jika Laragon auto virtual host aktif, bisa juga pakai:

   ```text
   http://sparepart-boss.test/
   ```

## Catatan Jika Database Lama Sudah Pernah Diimport

Kalau kamu sudah pernah import versi sebelumnya, tabel `spareparts` belum punya kolom `gambar`. Jalankan file berikut lewat phpMyAdmin:

```text
database/update_tambah_kolom_gambar.sql
```

Atau jalankan query ini:

```sql
ALTER TABLE spareparts
ADD COLUMN gambar VARCHAR(255) NULL AFTER harga;
```

Kalau belum pernah import sama sekali, cukup pakai `sparepart_motor_eas.sql` saja.

## Format Upload Gambar

Gambar bisa diupload dari halaman tambah atau edit sparepart.

Format yang diterima:

```text
jpg, jpeg, png, webp
```

Ukuran maksimal:

```text
2 MB
```

File upload otomatis disimpan di:

```text
assets/img/uploads/
```

## Placeholder Gambar Manual

Jika tidak upload gambar, website tetap menyiapkan placeholder otomatis.

Kalau ingin gambar asli tampil tanpa upload, simpan file PNG ke folder:

```text
assets/img/
```

Format nama gambar:

```text
Gambar-{id}-{nama-sparepart}.png
```

Contoh:

```text
Gambar-1-oli-mesin-10w-40.png
Gambar-2-busi-iridium.png
Gambar-17-cvt-roller-12-gram.png
```

Nama file yang dibutuhkan juga muncul pada card dan halaman detail barang.
