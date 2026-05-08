<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Admin Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row g-3 my-2">
    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_members; ?></h3>
                <p class="fs-5 text-muted">Anggota</p>
            </div>
            <i class="fas fa-users fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_stock; ?></h3>
                <p class="fs-5 text-muted">Buku</p>
            </div>
            <i class="fas fa-book fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_borrowings; ?></h3>
                <p class="fs-5 text-muted">Dipinjam</p>
            </div>
            <i class="fas fa-clipboard-list fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="p-3 bg-white shadow-sm d-flex justify-content-around align-items-center rounded">
            <div>
                <h3 class="fs-2"><?= $total_bookings; ?></h3>
                <p class="fs-5 text-muted">Booking</p>
            </div>
            <i class="fas fa-bookmark fs-1 primary-text border rounded-full secondary-bg p-3"></i>
        </div>
    </div>
</div>

<div class="row my-5">
    <div class="col-12 mt-4 text-center">
        <h4 class="text-muted">Selamat Datang di Panel Administrasi Perpustakaan</h4>
        <p>Silakan gunakan menu di samping untuk mengelola data anggota, buku, dan transaksi.</p>
    </div>
</div>
<?= $this->endSection() ?>