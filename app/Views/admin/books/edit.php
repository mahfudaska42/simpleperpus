<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Ubah Buku
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Ubah Buku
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
                <form action="<?= base_url('books/update/' . $book['id']); ?>" method="post"
                    enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="oldFoto" value="<?= $book['foto']; ?>">
                    <div class="form-group row">
                        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= ($validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                                id="judul" name="judul" autofocus
                                value="<?= (old('judul')) ? old('judul') : $book['judul'] ?>">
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
                                id="penulis" name="penulis"
                                value="<?= (old('penulis')) ? old('penulis') : $book['penulis'] ?>">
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
                                id="stock" name="stock" value="<?= (old('stock')) ? old('stock') : $book['stock'] ?>">
                            <div class="invalid-feedback">
                                <?= $validation->getError('stock'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-3">
                        <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                        <div class="col-sm-2">
                            <div class="img-preview-container">
                                <?php if ($book['foto']): ?>
                                    <img src="<?= base_url('img/' . $book['foto']) ?>" class="img-thumbnail img-preview">
                                    <i class="fas fa-book fa-3x primary-text img-preview-icon d-none"></i>
                                <?php else: ?>
                                    <i class="fas fa-book fa-3x primary-text img-preview-icon"></i>
                                    <img src="" class="img-thumbnail img-preview d-none">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="custom-file">
                                <input type="file"
                                    class="custom-file-input <?= ($validation->hasError('foto')) ? 'is-invalid' : ''; ?>"
                                    id="foto" name="foto" onchange="previewImg()">
                                <label class="custom-file-label" for="foto">
                                    <?= $book['foto'] ? $book['foto'] : 'Pilih Gambar..' ?>
                                </label>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('foto'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-4">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">Ubah Data</button>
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

        label.textContent = foto.files[0].name;

        const fileFoto = new FileReader();
        fileFoto.readAsDataURL(foto.files[0]);

        fileFoto.onload = function (e) {
            imgPreview.src = e.target.result;
            imgPreview.classList.remove('d-none');
            if (imgIcon) imgIcon.classList.add('d-none');
        }
    }
</script>
<?= $this->endSection() ?>