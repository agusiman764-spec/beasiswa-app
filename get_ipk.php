<?php
/**
 * File: get_ipk.php
 * Deskripsi: Endpoint AJAX yang mensimulasikan pemanggilan IPK terakhir mahasiswa
 *            secara otomatis dari sistem akademik (bukan input manual).
 *            Sesuai asumsi skenario: gunakan variable konstanta untuk IPK,
 *            contoh IPK = 3,4 (lolos) atau IPK = 2,9 (tidak lolos).
 * Initial State : Tidak ada parameter wajib
 * Final State   : Mengembalikan JSON {ipk: float}
 * Author: Ayunan | Versi: 1.0 / 2026-07-04
 */
require_once 'config/koneksi.php';
header('Content-Type: application/json');

session_start();

// Mode simulasi bisa dipilih lewat query string ?mode=lolos / ?mode=gagal
// Jika tidak ada parameter, sistem memilih salah satu konstanta secara acak
// untuk mendemonstrasikan kedua kondisi (>=3 dan <3) sesuai ketentuan asesmen.
$mode = isset($_GET['mode']) ? $_GET['mode'] : null;

if ($mode === 'lolos') {
    $ipk = IPK_KONSTANTA_LOLOS;
} elseif ($mode === 'gagal') {
    $ipk = IPK_KONSTANTA_TIDAK_LOLOS;
} else {
    // Simulasi otomatis dari "sistem": pilih salah satu konstanta
    $ipk = (mt_rand(0, 1) === 1) ? IPK_KONSTANTA_LOLOS : IPK_KONSTANTA_TIDAK_LOLOS;
}

// Simpan ke session agar konsisten selama proses pendaftaran berlangsung
$_SESSION['ipk_terakhir'] = $ipk;

echo json_encode([
    'ipk' => $ipk,
    'memenuhi_syarat' => $ipk >= 3.00
]);
