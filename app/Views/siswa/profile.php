<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Profil Saya
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Pengaturan Profil
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-md-8 offset-md-2 mt-4">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded overflow-hidden">
            <div class="bg-primary p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-white"></i>
                </div>
                <h4 class="text-white mb-0">
                    <?= $user['nama']; ?>
                </h4>
                <small class="text-white-50">Siswa Perpustakaan</small>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('siswa/update-profile'); ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control form-control-lg"
                            value="<?= old('username', $user['username']); ?>" required>
                        <small class="text-muted">Gunakan username yang unik untuk login.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"
                            required><?= old('alamat', $user['alamat']); ?></textarea>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-3 text-primary"><i class="fas fa-key me-2"></i> Ganti Password</h5>
                    <p class="small text-muted mb-4">Kosongkan jika tidak ingin mengubah password.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Konfirmasi Password</label>
                            <input type="password" name="pass_confirm" class="form-control"
                                placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg btn-block shadow-sm">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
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