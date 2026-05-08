<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Ubah Anggota
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Ubah Anggota
<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
<a href="<?= base_url('dashboard/admin') ?>" class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
</a>
<a href="<?= base_url('members') ?>" class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-users me-2"></i> Data Anggota
</a>
<a href="<?= base_url('books') ?>" class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-book me-2"></i> Data Buku
</a>
<a href="<?= base_url('borrowings') ?>" class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-clipboard-list me-2"></i> Peminjaman
</a>
<a href="<?= base_url('borrowings/returns') ?>"
    class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-undo me-2"></i> Pengembalian
</a>
<a href="<?= base_url('borrowings/bookings') ?>" class="list-group-item list-group-item-action bg-transparent second-text"><i class="fas fa-bookmark me-2"></i> Daftar Booking</a>
<a href="<?= base_url('settings') ?>" class="list-group-item list-group-item-action bg-transparent second-text">
    <i class="fas fa-cog me-2"></i> Pengaturan
</a>
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-8">
        <div class="card shadow-sm border-0 rounded">
            <div class="card-body">
                <form action="<?= base_url('members/update/' . $member['id']); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="form-group row">
                        <label for="nama" class="col-sm-3 col-form-label">Nama Lengkap</label>
                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : ''; ?>"
                                id="nama" name="nama" autofocus
                                value="<?= (old('nama')) ? old('nama') : $member['nama'] ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('nama'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="username" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control <?= ($validation->hasError('username')) ? 'is-invalid' : ''; ?>"
                                id="username" name="username"
                                value="<?= (old('username')) ? old('username') : $member['username'] ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('username'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="password" class="col-sm-3 col-form-label">Password</label>
                        <div class="col-sm-9">
                            <input type="password"
                                class="form-control <?= ($validation->hasError('password')) ? 'is-invalid' : ''; ?>"
                                id="password" name="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <div class="invalid-feedback">
                                <?= $validation->getError('password'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                        <div class="col-sm-9">
                            <textarea class="form-control <?= ($validation->hasError('alamat')) ? 'is-invalid' : ''; ?>"
                                id="alamat" name="alamat"
                                rows="3"><?= (old('alamat')) ? old('alamat') : $member['alamat'] ?></textarea>
                            <div class="invalid-feedback">
                                <?= $validation->getError('alamat'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-4">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary">Ubah Data</button>
                            <a href="<?= base_url('members'); ?>" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>