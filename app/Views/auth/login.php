<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Login
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 font-weight-bold text-gray-900">Selamat Datang</h1>
                        <p class="text-muted">Silahkan login untuk melanjutkan</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('login/process') ?>" method="post">
                        <div class="form-group mb-3">
                            <label for="username"
                                class="font-weight-bold small text-muted text-uppercase">Username</label>
                            <input type="text" class="form-control form-control-lg" id="username" name="username"
                                placeholder="Masukkan username" required autofocus>
                        </div>
                        <div class="form-group mb-4">
                            <label for="password"
                                class="font-weight-bold small text-muted text-uppercase">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password"
                                placeholder="Masukkan password" required>
                        </div>
                        <button type="submit"
                            class="btn btn-primary btn-lg btn-block shadow-sm font-weight-bold">LOGIN</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="<?= base_url('/') ?>" class="small text-muted">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>