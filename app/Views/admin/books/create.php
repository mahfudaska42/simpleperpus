<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Tambah Buku
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Tambah Buku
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
                <form action="<?= base_url('books/store'); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="form-group row">
                        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= ($validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                                id="judul" name="judul" autofocus value="<?= old('judul'); ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('judul'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="penulis" class="col-sm-2 col-form-label">Penulis</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= ($validation->hasError('penulis')) ? 'is-invalid' : ''; ?>"
                                id="penulis" name="penulis" value="<?= old('penulis'); ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('penulis'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="stock" class="col-sm-2 col-form-label">Stock</label>
                        <div class="col-sm-10">
                            <input type="number"
                                class="form-control <?= ($validation->hasError('stock')) ? 'is-invalid' : ''; ?>"
                                id="stock" name="stock" value="<?= old('stock'); ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('stock'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                        <div class="col-sm-2">
                            <div class="img-preview-container">
                                <i class="fas fa-book fa-3x primary-text img-preview-icon"></i>
                                <img src="" class="img-thumbnail img-preview d-none">
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="custom-file">
                                <input type="file"
                                    class="custom-file-input <?= ($validation->hasError('foto')) ? 'is-invalid' : ''; ?>"
                                    id="foto" name="foto" onchange="previewImg()">
                                <label class="custom-file-label" for="foto">Pilih Gambar..</label>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('foto'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-4">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">Tambah Data</button>
                            <a href="<?= base_url('books'); ?>" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function previewImg() {
        const foto = document.querySelector('#foto');
        const imgPreview = document.querySelector('.img-preview');
        const imgIcon = document.querySelector('.img-preview-icon');
        const label = document.querySelector('.custom-file-label');

        if (foto.files && foto.files[0]) {
            label.textContent = foto.files[0].name;

            const fileFoto = new FileReader();
            fileFoto.readAsDataURL(foto.files[0]);

            fileFoto.onload = function (e) {
                imgPreview.src = e.target.result;
                imgPreview.classList.remove('d-none');
                imgIcon.classList.add('d-none');
            }
        }
    }
</script>
<?= $this->endSection() ?>