<?php
/**
 * File: daftar.php
 * Deskripsi: Halaman form pendaftaran beasiswa (Registrasi Beasiswa).
 *            Menerapkan seluruh ketentuan pada skenario asesmen:
 *            - IPK otomatis (tidak diinput manual, diambil dari sistem/konstanta)
 *            - Jika IPK < 3 -> pilihan beasiswa, upload berkas, simpan dinonaktifkan
 *            - Jika IPK >= 3 -> kursor otomatis fokus ke pilihan beasiswa
 * Initial State : Tabel jenis_beasiswa terisi
 * Final State   : Form pendaftaran siap diisi dan disubmit ke proses_daftar.php
 * Author: Ayunan | Versi: 1.0 / 2026-07-04
 */
require_once 'config/koneksi.php';

$halaman_aktif = 'daftar';
$judul_halaman = 'Daftar Beasiswa';

$query = "SELECT * FROM jenis_beasiswa ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $query);

include 'includes/header.php';
?>

<h4 class="page-title">DAFTAR BEASISWA</h4>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-1"></i> <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-form">
            <div class="card-header">
                <i class="bi bi-file-earmark-text me-1"></i> Registrasi Beasiswa
            </div>
            <div class="card-body p-4">
                <form id="formDaftar" action="proses_daftar.php" method="POST" enctype="multipart/form-data" novalidate>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Masukkan Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama lengkap sesuai KTM" required minlength="3" maxlength="100">
                        <div class="invalid-feedback">Nama wajib diisi (minimal 3 karakter).</div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Masukkan Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="contoh: nama@mail.com" required>
                        <div class="invalid-feedback">Format email tidak valid.</div>
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="contoh: 081234567890"
                               inputmode="numeric" pattern="[0-9]{9,15}" required maxlength="15">
                        <div class="invalid-feedback">Nomor HP hanya boleh berupa angka (9-15 digit).</div>
                    </div>

                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester Saat Ini <span class="text-danger">*</span></label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="" selected disabled>Pilih</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                        <div class="invalid-feedback">Silakan pilih semester (1-8).</div>
                        <div class="form-text">Program S1 maksimal 8 semester.</div>
                    </div>

                    <div class="mb-3">
                        <label for="ipk" class="form-label">IPK Terakhir</label>
                        <div class="input-group">
                            <input type="text" class="form-control ipk-box" id="ipk" name="ipk_display" readonly placeholder="Memuat IPK...">
                            <button type="button" id="btnCekIpk" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-repeat"></i> Cek IPK
                            </button>
                        </div>
                        <input type="hidden" id="ipk_value" name="ipk" value="">
                        <div id="ipkInfo" class="mt-1"></div>
                        <div class="form-text">IPK diambil otomatis dari sistem akademik saat halaman dimuat / tombol "Cek IPK" ditekan.</div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_beasiswa" class="form-label">Pilihan Beasiswa <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_beasiswa" name="jenis_beasiswa_id" required disabled>
                            <option value="" selected disabled>Pilihan Beasiswa</option>
                            <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                                <option value="<?= $row['id'] ?>" data-syarat="<?= htmlspecialchars($row['keterangan_syarat']) ?>">
                                    <?= htmlspecialchars($row['nama_beasiswa']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="invalid-feedback">Silakan pilih jenis beasiswa.</div>
                        <div id="syaratBeasiswa" class="form-text"></div>
                    </div>

                    <div class="mb-3">
                        <label for="berkas_syarat" class="form-label">Upload Berkas Syarat <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="berkas_syarat" name="berkas_syarat" required disabled accept=".pdf,.jpg,.jpeg,.png,.zip">
                        <div class="invalid-feedback">Berkas wajib diunggah (format pdf/jpg/png/zip, maks. 2MB).</div>
                        <div class="form-text">Format yang didukung: PDF, JPG, PNG, atau ZIP (maksimal 2MB).</div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" id="btnDaftar" class="btn btn-primary px-4" disabled>
                            <i class="bi bi-send-check me-1"></i> Daftar
                        </button>
                        <button type="reset" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<footer class="app-footer">
    Sistem Pendaftaran Beasiswa Online &mdash; Skema Sertifikasi Junior Web Developer (FR.SKEMA-02-07)
</footer>

<?php
mysqli_close($koneksi);
$script_tambahan = '<script src="assets/js/validasi.js"></script>';
include 'includes/footer.php';
?>
