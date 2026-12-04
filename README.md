# Pemrograman Dasar (PHP)

Repositori ini berisi kumpulan latihan dan materi praktik mata kuliah **Pemrograman Dasar** menggunakan bahasa pemrograman **PHP** (dijalankan melalui XAMPP/LAMPP).

## Struktur Folder & Materi

- **`minggu1.php` – `minggu6.php`**: Dasar-dasar pemrograman PHP (sintaks dasar, variabel, tipe data, percabangan, perulangan, fungsi, dan array).
- **`minggu9/`**: Penanganan Form HTML (`GET` & `POST`), validasi form sederhana, dan kalkulator (`form1.html`, `form2.html`, `proses1.php`, `proses2.php`, `form_validasi.php`, `kalkulator.php`, `latihan_pesan.php`).
- **`minggu10/`**: Filter input dan registrasi (`filter_dasar.php`, `registrasi_lomba.php`).
- **`minggu11/`**: Manipulasi string (`string_dasar.php`, `uji_string.php`, `username.php`, `analisis_teks.php`, `masking.php`).
- **`minggu12/`**: Operasi file (membaca/menulis file `.txt` dan `.csv`, counter, log aktivitas, dan buku tamu).
- **`minggu13/`**: Operasi CRUD (Create, Read, Update, Delete) dengan database MySQL (`database.sql`, `koneksi.php`, `index.php`, `tambah.php`, `edit.php`, `hapus.php`, `cek.php`).

## Cara Menjalankan

1. Pastikan **XAMPP/LAMPP** sudah terinstal dan service **Apache** (serta **MySQL** untuk materi `minggu13`) dalam keadaan berjalan.
2. Letakkan folder ini di dalam direktori `htdocs` (misalnya `/opt/lampp/htdocs/PemrogramanDasar`).
3. Untuk `minggu13/`, impor file `minggu13/database.sql` ke phpMyAdmin atau MySQL terlebih dahulu.
4. Buka browser dan akses melalui:
   ```text
   http://localhost/PemrogramanDasar/
   ```
