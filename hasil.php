<?php
/**
 * File: hasil.php
 * Deskripsi: Menampilkan hasil pendaftaran beasiswa. Jika parameter ?id= tersedia,
 *            tampilkan detail pendaftaran terbaru secara menonjol (initial state
 *            setelah submit). Seluruh riwayat pendaftaran juga ditampilkan dalam tabel,
 *            lengkap dengan elemen status_ajuan.
 * Initial State : Tabel pendaftaran_beasiswa dapat kosong atau terisi
 * Final State   : Data ditampilkan ke pengguna sesuai ketentuan butir 10
 * Author: Ayunan | Versi: 1.0 / 2026-07-04
 */
require_once 'config/koneksi.php';

$halaman_aktif = 'hasil';
$judul_halaman = 'Hasil Pendaftaran';

$id_terbaru = isset($_GET['id']) ? intval($_GET['id']) : 0;
$detail = null;

if ($id_terbaru > 0) {
    $stmt = mysqli_prepare($koneksi, "
        SELECT p.*, j.nama_beasiswa
        FROM pendaftaran_beasiswa p
        JOIN jenis_beasiswa j ON j.id = p.jenis_beasiswa_id
        WHERE p.id = ?
    ");
    mysqli_stmt_bind_param($stmt, 'i', $id_terbaru);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $detail = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

$query_semua = "
    SELECT p.*, j.nama_beasiswa
    FROM pendaftaran_beasiswa p
    JOIN jenis_beasiswa j ON j.id = p.jenis_beasiswa_id
    ORDER BY p.created_at DESC
";
$semua = mysqli_query($koneksi, $query_semua);

include 'includes/header.php';
?>

<h4 class="page-title">HASIL PENDAFTARAN BEASISWA</h4>

<?php if ($detail): ?>
<div class="alert alert-success mb-4">
    <i class="bi bi-check-circle-fill me-1"></i> Pendaftaran berhasil disimpan! Berikut rincian data Anda:
</div>
<div class="card card-form mb-4">
    <div class="card-header"><i class="bi bi-clipboard-check me-1"></i> Detail Pendaftaran Terbaru</div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th width="220">Nama</th><td><?= htmlspecialchars($detail['nama']) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($detail['email']) ?></td></tr>
            <tr><th>Nomor HP</th><td><?= htmlspecialchars($detail['no_hp']) ?></td></tr>
            <tr><th>Semester</th><td><?= htmlspecialchars($detail['semester']) ?></td></tr>
            <tr><th>IPK Terakhir</th><td><?= number_format($detail['ipk'], 2) ?></td></tr>
            <tr><th>Pilihan Beasiswa</th><td><?= htmlspecialchars($detail['nama_beasiswa']) ?></td></tr>
            <tr><th>Berkas Syarat</th><td>
                <a href="uploads/<?= htmlspecialchars($detail['berkas_syarat']) ?>" target="_blank">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i><?= htmlspecialchars($detail['berkas_syarat']) ?>
                </a>
            </td></tr>
            <tr><th>Status Ajuan</th><td><span class="status-badge status-belum"><?= htmlspecialchars($detail['status_ajuan']) ?></span></td></tr>
            <tr><th>Tanggal Daftar</th><td><?= date('d M Y, H:i', strtotime($detail['created_at'])) ?></td></tr>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card card-form">
    <div class="card-header"><i class="bi bi-table me-1"></i> Riwayat Seluruh Pendaftaran</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Semester</th>
                        <th>IPK</th>
                        <th>Pilihan Beasiswa</th>
                        <th>Berkas</th>
                        <th>Status Ajuan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($semua) > 0): $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($semua)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td><?= htmlspecialchars($row['semester']) ?></td>
                                <td><?= number_format($row['ipk'], 2) ?></td>
                                <td><?= htmlspecialchars($row['nama_beasiswa']) ?></td>
                                <td><a href="uploads/<?= htmlspecialchars($row['berkas_syarat']) ?>" target="_blank"><i class="bi bi-paperclip"></i></a></td>
                                <td><span class="status-badge status-belum"><?= htmlspecialchars($row['status_ajuan']) ?></span></td>
                                <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10" class="text-center text-muted py-4">Belum ada data pendaftaran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="app-footer">
    Sistem Pendaftaran Beasiswa Online &mdash; Skema Sertifikasi Junior Web Developer (FR.SKEMA-02-07)
</footer>

<?php
mysqli_close($koneksi);
include 'includes/footer.php';
?>
