<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Input Peminjaman
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 48px;
        border: 1px solid #ced4da;
        border-radius: 0.5rem;
        padding: 10px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Input Peminjaman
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
<a href="<?= base_url('borrowings') ?>"
    class="list-group-item list-group-item-action bg-transparent second-text">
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
    <div class="col-md-8">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded">
            <div class="card-body">
                <form action="<?= base_url('borrowings/store'); ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">Member Siswa</label>
                        <div class="col-sm-9">
                            <select name="user_id" id="user_id" class="form-control select2-member" required>
                                <option value="">Cari Nama Member...</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">Pilih Buku</label>
                        <div class="col-sm-9">
                            <select name="book_id" id="book_id" class="form-control select2-book" required>
                                <option value="">Cari Judul Buku...</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">Tgl Pinjam</label>
                        <div class="col-sm-9">
                            <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d'); ?>"
                                required>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label">Tgl Kembali</label>
                        <div class="col-sm-9">
                            <input type="date" name="tgl_kembali" class="form-control"
                                value="<?= date('Y-m-d', strtotime('+' . $setting['lama_pinjam'] . ' days')); ?>"
                                required>
                            <small class="text-muted">*Default <?= $setting['lama_pinjam']; ?> hari peminjaman</small>
                        </div>
                    </div>

                    <div class="form-group row mt-5">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary px-4">Proses Peminjaman</button>
                            <a href="<?= base_url('borrowings'); ?>" class="btn btn-secondary px-4">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        // Flash Data Notifications
        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                title: 'Gagal',
                text: "<?= session()->getFlashdata('error'); ?>",
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('pesan')): ?>
            Swal.fire({
                title: 'Berhasil',
                text: "<?= session()->getFlashdata('pesan'); ?>",
                icon: 'success',
                confirmButtonColor: '#3085d6'
            });
        <?php endif; ?>

        $('.select2-member').select2({
            ajax: {
                url: '<?= base_url('borrowings/searchMembers'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            placeholder: 'Masukkan nama anggota...',
            minimumInputLength: 2
        });

        $('.select2-book').select2({
            ajax: {
                url: '<?= base_url('borrowings/searchBooks'); ?>',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            placeholder: 'Masukkan judul buku...',
            minimumInputLength: 2
        });
    });
</script>
<?= $this->endSection() ?>