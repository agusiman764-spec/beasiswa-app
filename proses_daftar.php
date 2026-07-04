<?php
/**
 * File: proses_daftar.php
 * Deskripsi: Memproses data form pendaftaran beasiswa: validasi server-side,
 *            upload berkas syarat, dan penyimpanan ke database dengan
 *            elemen status_ajuan = "belum di verifikasi".
 * Initial State : Data terkirim via POST dari daftar.php
 * Final State   : Data tersimpan di tabel pendaftaran_beasiswa, redirect ke hasil.php
 * Author: Ayunan | Versi: 1.0 / 2026-07-04
 */
require_once 'config/koneksi.php';
session_start();

function tolak($pesan) {
    header('Location: daftar.php?error=' . urlencode($pesan));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    tolak('Metode akses tidak valid.');
}

// ==== 1. Ambil & bersihkan input ====
$nama     = trim($_POST['nama'] ?? '');
$email    = trim($_POST['email'] ?? '');
$no_hp    = trim($_POST['no_hp'] ?? '');
$semester = intval($_POST['semester'] ?? 0);
$ipk      = floatval($_POST['ipk'] ?? 0);
$jenis_id = intval($_POST['jenis_beasiswa_id'] ?? 0);

// ==== 2. Validasi Nama ====
if (strlen($nama) < 3) {
    tolak('Nama wajib diisi minimal 3 karakter.');
}

// ==== 3. Validasi Email ====
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    tolak('Format email tidak valid.');
}

// ==== 4. Validasi Nomor HP (harus angka, 9-15 digit) ====
if (!preg_match('/^[0-9]{9,15}$/', $no_hp)) {
    tolak('Nomor HP hanya boleh berupa angka (9-15 digit).');
}

// ==== 5. Validasi Semester (1-8, khusus S1) ====
if ($semester < 1 || $semester > 8) {
    tolak('Semester harus antara 1 sampai 8.');
}

// ==== 6. Validasi IPK: harus >= 3 agar dapat melanjutkan pendaftaran ====
// (IPK diambil dari sistem/konstanta pada get_ipk.php, bukan input manual pengguna)
if ($ipk < 3.00) {
    tolak('IPK belum memenuhi syarat minimal (3,00). Pendaftaran tidak dapat dilanjutkan.');
}

// ==== 7. Validasi jenis beasiswa dipilih & valid ====
$cek = mysqli_query($koneksi, "SELECT id FROM jenis_beasiswa WHERE id = " . intval($jenis_id));
if (!$cek || mysqli_num_rows($cek) === 0) {
    tolak('Silakan pilih jenis beasiswa yang valid.');
}

// ==== 8. Validasi & proses upload berkas syarat ====
if (!isset($_FILES['berkas_syarat']) || $_FILES['berkas_syarat']['error'] !== UPLOAD_ERR_OK) {
    tolak('Berkas syarat wajib diunggah.');
}

$file        = $_FILES['berkas_syarat'];
$ekstensiOk  = ['pdf', 'jpg', 'jpeg', 'png', 'zip'];
$ekstensi    = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$maksUkuran  = 2 * 1024 * 1024; // 2MB

if (!in_array($ekstensi, $ekstensiOk)) {
    tolak('Format berkas tidak didukung. Gunakan PDF, JPG, PNG, atau ZIP.');
}
if ($file['size'] > $maksUkuran) {
    tolak('Ukuran berkas maksimal 2MB.');
}

$folderUpload = __DIR__ . '/uploads/';
if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0755, true);
}

$namaFileBaru = 'berkas_' . date('Ymd_His') . '_' . uniqid() . '.' . $ekstensi;
$tujuanUpload = $folderUpload . $namaFileBaru;

if (!move_uploaded_file($file['tmp_name'], $tujuanUpload)) {
    tolak('Gagal mengunggah berkas syarat. Silakan coba lagi.');
}

// ==== 9. Simpan ke database dengan status_ajuan default ====
$status_ajuan = 'belum di verifikasi';

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO pendaftaran_beasiswa
        (nama, email, no_hp, semester, ipk, jenis_beasiswa_id, berkas_syarat, status_ajuan)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt, 'sssidiss',
    $nama, $email, $no_hp, $semester, $ipk, $jenis_id, $namaFileBaru, $status_ajuan
);
// Catatan tipe: s-string, i-int, d-double -> urutan: s s s i d i s s
// nama(s) email(s) no_hp(s) semester(i) ipk(d) jenis_id(i) berkas(s) status(s)

if (!mysqli_stmt_execute($stmt)) {
    tolak('Gagal menyimpan data pendaftaran: ' . mysqli_error($koneksi));
}

$id_baru = mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

// ==== 10. Redirect ke halaman Hasil menampilkan data yang baru didaftarkan ====
header('Location: hasil.php?id=' . $id_baru);
exit;
