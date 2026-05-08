<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Dashboard Siswa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Dashboard Saya
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row g-3 my-2">
    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $sedang_dipinjam; ?></h3>
                <p class="fs-5 text-muted">Dipinjam</p>
            </div>
            <i class="fas fa-book-open fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_booking; ?></h3>
                <p class="fs-5 text-muted">Booking</p>
            </div>
            <i class="fas fa-bookmark fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_membaca; ?></h3>
                <p class="fs-5 text-muted">Membaca</p>
            </div>
            <i class="fas fa-history fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2">Rp <?= number_format($total_denda, 0, ',', '.'); ?></h3>
                <p class="fs-5 text-muted">Denda</p>
            </div>
            <i class="fas fa-money-bill-wave fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>
</div>

<div class="row my-5">
    <div class="col-12 text-between d-flex justify-content-between align-items-center">
        <h3 class="fs-4 mb-3">Buku yang Sedang Dipinjam</h3>
        <a href="<?= base_url('siswa/loans'); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="col-12">
        <div class="table-responsive bg-white rounded shadow-sm p-4">
            <table class="table table-hover bg-white rounded shadow-sm table-borderless align-middle">
                <thead>
                    <tr>
                        <th scope="col" width="50">#</th>
                        <th scope="col">Judul Buku</th>
                        <th scope="col" class="text-center">Tanggal Pinjam</th>
                        <th scope="col" class="text-center">Tenggat Waktu</th>
                        <th scope="col" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($peminjaman_aktif as $p): ?>
                        <tr>
                            <th scope="row"><?= $i++; ?></th>
                            <td><?= $p['judul_buku']; ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($p['tgl_pinjam'])); ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($p['tgl_kembali'])); ?></td>
                            <td class="text-center"><span class="badge badge-warning">Dipinjam</span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($peminjaman_aktif)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Ayo mulai membaca! Anda belum memiliki
                                peminjaman aktif.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>