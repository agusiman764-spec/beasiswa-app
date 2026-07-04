================================================================================
 SISTEM PENDAFTARAN BEASISWA ONLINE
 Skema Sertifikasi: JUNIOR WEB DEVELOPER (FR.SKEMA-02-07)
 Tugas Praktik Demonstrasi - FR.IA.02
================================================================================

1. DESKRIPSI
--------------------------------------------------------------------------------
Aplikasi web untuk pendaftaran beasiswa mahasiswa secara online. Kampus
menyeleksi pengajuan beasiswa berdasarkan Index Prestasi Kumulatif (IPK)
terakhir mahasiswa. Dibangun dengan:
  - HTML5 + Bootstrap 5 (tampilan responsif, mirip mock-up pada dokumen tugas)
  - PHP Native (tanpa framework) menggunakan mysqli
  - MySQL sebagai basis data
  - JavaScript (vanilla) untuk validasi form & logika IPK otomatis

2. STRUKTUR FOLDER
--------------------------------------------------------------------------------
beasiswa/
|-- config/
|   `-- koneksi.php          -> Koneksi database & konstanta IPK otomatis
|-- includes/
|   |-- header.php           -> Header umum + navigasi tab (mirip mock-up)
|   `-- footer.php           -> Footer umum + pemuatan script
|-- assets/
|   |-- css/style.css        -> Styling kustom (browser-frame, kartu, dsb.)
|   `-- js/validasi.js       -> Validasi form & logika aktif/pasif komponen
|-- uploads/                 -> Folder penyimpanan berkas syarat yang diunggah
|-- database.sql             -> Skrip pembuatan database & data awal
|-- index.php                -> Entry point (redirect ke pilihan_beasiswa.php)
|-- pilihan_beasiswa.php     -> Menu 1: Jenis pilihan beasiswa & syarat
|-- daftar.php                -> Menu 2: Form pendaftaran beasiswa
|-- get_ipk.php               -> Endpoint AJAX simulasi IPK otomatis dari sistem
|-- proses_daftar.php         -> Proses validasi server-side, upload, simpan DB
|-- hasil.php                 -> Menu 3: View hasil pendaftaran (status_ajuan)
`-- readme.txt                -> Dokumen ini

3. CARA MENJALANKAN (XAMPP)
--------------------------------------------------------------------------------
  1. Copy folder "beasiswa" ke dalam htdocs (contoh: C:\xampp\htdocs\beasiswa)
  2. Jalankan Apache & MySQL melalui XAMPP Control Panel
  3. Buka phpMyAdmin (http://localhost/phpmyadmin), buat/import database dengan
     menjalankan file database.sql (tab Import atau SQL)
  4. Pastikan folder "uploads/" memiliki izin tulis (writable)
  5. Akses aplikasi melalui browser: http://localhost/beasiswa/

4. PEMETAAN KE KETENTUAN SKENARIO ASESMEN
--------------------------------------------------------------------------------
  No.  Ketentuan Skenario                                   Implementasi
  ---  ----------------------------------------------------  --------------------------------
  1    Menu: Pilihan Beasiswa, Daftar, Hasil                 Tab navigasi di header.php
  1a   Minimal 2 jenis beasiswa + syarat                     Tabel jenis_beasiswa (3 data awal)
  1b   Daftar Beasiswa (form)                                daftar.php + proses_daftar.php
  1c   View Hasil                                            hasil.php
  2    Nama wajib diisi                                      Validasi client (JS) & server (PHP)
  2    Email dicek formatnya                                 Regex JS + filter_var PHP
  2    No HP hanya angka                                     Pattern regex + filter input JS
  2    Semester 1-8 (S1)                                     <select> dibatasi opsi 1-8
  2    IPK tidak diinput, otomatis dari sistem (konstanta)   get_ipk.php (konstanta 3.4 / 2.9)
  2    IPK < 3 -> elemen non-aktif                            validasi.js (disable elemen terkait)
  2    IPK >= 3 -> fokus otomatis ke pilihan beasiswa         validasi.js (.focus())
  2    Upload berkas syarat (pdf/jpg/zip)                    input file + validasi ekstensi & ukuran
  2    status_ajuan = "belum di verifikasi" saat daftar       proses_daftar.php (default DB)
  2    Tampilan hasil memuat semua elemen + status_ajuan      hasil.php

5. CATATAN
--------------------------------------------------------------------------------
  - Untuk mendemonstrasikan kedua kondisi IPK saat asesmen, gunakan tombol
    "Cek IPK" pada form pendaftaran (nilai berganti acak antara 3,4 dan 2,9),
    atau akses langsung: get_ipk.php?mode=lolos / get_ipk.php?mode=gagal
  - Kredensial database default: host=localhost, user=root, password=(kosong),
    sesuaikan pada config/koneksi.php jika berbeda.
  - Author: Ayunan | Versi 1.0 | 2026-07-04
================================================================================
