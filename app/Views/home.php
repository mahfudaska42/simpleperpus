<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Menu Utama
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card hero-card p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-4 font-weight-bold mb-3" style="color: var(--primary-color);">Perpustakaan
                            Digital</h1>
                        <p class="lead text-muted">Akses ribuan buku dan jurnal dengan mudah dan cepat.</p>
                    </div>

                    <div class="row text-center">
                        <div class="col-md-6 mb-4">
                            <a href="<?= base_url('login') ?>" class="text-decoration-none">
                                <div class="card h-100 p-4 border-0 shadow-sm hover-effect">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-center">
                                            <div class="menu-icon-wrapper">
                                                <i class="fas fa-user-shield"></i>
                                            </div>
                                        </div>
                                        <h3 class="h4 font-weight-bold text-dark">Login Admin</h3>
                                        <p class="text-muted mt-2">Masuk sebagai administrator untuk mengelola data buku
                                            dan anggota.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-4">
                            <a href="<?= base_url('login') ?>" class="text-decoration-none">
                                <div class="card h-100 p-4 border-0 shadow-sm hover-effect">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-center">
                                            <div class="menu-icon-wrapper">
                                                <i class="fas fa-user-graduate"></i>
                                            </div>
                                        </div>
                                        <h3 class="h4 font-weight-bold text-dark">Login Siswa</h3>
                                        <p class="text-muted mt-2">Masuk sebagai siswa untuk meminjam buku dan melihat
                                            riwayat.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <p class="text-muted small">&copy;
                <?= date('Y') ?> Perpustakaan Digital. All rights reserved.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>