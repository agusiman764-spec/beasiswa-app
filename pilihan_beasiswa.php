<?php
/**
 * File: pilihan_beasiswa.php
 * Deskripsi: Halaman utama - menampilkan jenis pilihan beasiswa
 *            dan ketentuan syarat minimal 2 pilihan (Akademik, Non Akademik, dst)
 * Initial State : Tabel jenis_beasiswa sudah terisi
 * Final State   : Daftar jenis beasiswa & syarat ditampilkan ke pengguna
 * Author: Ayunan | Versi: 1.0 / 2026-07-04
 */
require_once 'config/koneksi.php';

$halaman_aktif = 'pilihan';
$judul_halaman = 'Pilihan Beasiswa';

$query = "SELECT * FROM jenis_beasiswa ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $query);

include 'includes/header.php';
?>

<h4 class="page-title">DAFTAR JENIS BEASISWA</h4>
<p class="text-center text-muted mb-4">
    Silakan pilih jenis beasiswa sesuai minat dan kualifikasi Anda. Setiap jenis beasiswa
    memiliki ketentuan syarat masing-masing, termasuk syarat Index Prestasi Kumulatif (IPK) minimal.
</p>

<div class="row g-4">
    <?php if (mysqli_num_rows($hasil) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
            <div class="col-md-4">
                <div class="beasiswa-card p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold text-primary mb-0"><?= htmlspecialchars($row['nama_beasiswa']) ?></h6>
                        <span class="badge badge-ipk">IPK &ge; <?= number_format($row['ipk_minimal'], 2) ?></span>
                    </div>
                    <p class="small text-muted mb-0"><?= htmlspecialchars($row['keterangan_syarat']) ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning">Belum ada data jenis beasiswa.</div>
        </div>
    <?php endif; ?>
</div>

<div class="text-center mt-4">
    <a href="daftar.php" class="btn btn-primary px-4">
        <i class="bi bi-pencil-square me-1"></i> Daftar Sekarang
    </a>
</div>

<footer class="app-footer">
    Sistem Pendaftaran Beasiswa Online &mdash; Skema Sertifikasi Junior Web Developer (FR.SKEMA-02-07)
</footer>

<?php
mysqli_close($koneksi);
include 'includes/footer.php';
?>
