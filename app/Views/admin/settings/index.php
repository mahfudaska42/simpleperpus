<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Pengaturan Perpustakaan
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Pengaturan Perpustakaan
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-md-10">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded overflow-hidden mt-4">
            <div class="bg-primary p-3">
                <h5 class="text-white mb-0"><i class="fas fa-tools me-2"></i> Konfigurasi Aturan Perpustakaan</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('settings/update'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id" value="<?= $setting['id']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Lama Peminjaman Buku</label>
                            <div class="input-group">
                                <input type="number" name="lama_pinjam" class="form-control form-control-lg"
                                    value="<?= $setting['lama_pinjam']; ?>" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                            <small class="text-muted">Berapa lama siswa diperbolehkan meminjam buku.</small>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Maksimal Buku Dipinjam</label>
                            <div class="input-group">
                                <input type="number" name="maks_buku" class="form-control form-control-lg"
                                    value="<?= $setting['maks_buku']; ?>" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">Buku</span>
                                </div>
                            </div>
                            <small class="text-muted">Jumlah maksimal buku yang boleh dipinjam sekaligus.</small>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Batas Waktu Booking</label>
                            <div class="input-group">
                                <input type="number" name="batas_booking" class="form-control form-control-lg"
                                    value="<?= $setting['batas_booking']; ?>" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">Jam</span>
                                </div>
                            </div>
                            <small class="text-muted">Batas waktu buku di-booking sebelum otomatis dibatalkan.</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Nominal Denda Per Hari</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="denda_per_hari" class="form-control form-control-lg"
                                    value="<?= (int) $setting['denda_per_hari']; ?>" required>
                            </div>
                            <small class="text-muted">Biaya denda keterlambatan per satu hari.</small>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Maksimal Total Denda</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="maks_denda" class="form-control form-control-lg"
                                    value="<?= (int) $setting['maks_denda']; ?>" required>
                            </div>
                            <small class="text-muted">Batas maksimal denda yang harus dibayarkan (caps denda).</small>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            <i class="fas fa-save me-2"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded overflow-hidden mt-5">
            <div class="bg-secondary p-3">
                <h5 class="text-white mb-0"><i class="fas fa-user-plus me-2"></i> Tambah Administrator Baru</h5>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('error_admin')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error_admin'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('settings/add-admin'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Nama Admin">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required
                                placeholder="Username untuk login">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required
                                placeholder="Min. 6 karakter">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Konfirmasi Password</label>
                            <input type="password" name="pass_confirm" class="form-control" required
                                placeholder="Ulangi password">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-secondary shadow-sm">
                            <i class="fas fa-user-shield me-2"></i> Daftarkan Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        const flashData = $('.flash-data').data('flashdata');
        if (flashData) {
            Swal.fire({
                title: 'Berhasil',
                text: flashData,
                icon: 'success'
            });
        }
    });
</script>
<?= $this->endSection() ?>