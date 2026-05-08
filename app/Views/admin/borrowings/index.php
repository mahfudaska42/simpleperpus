<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Data Peminjaman
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Data Peminjaman
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <div class="row mb-3 mt-4">
            <div class="col-md-6">
                <a href="<?= base_url('borrowings/create'); ?>" class="btn btn-primary">Input Peminjaman</a>
            </div>
            <div class="col-md-6">
                <form action="" method="get" class="d-flex justify-content-end">
                    <div class="input-group w-75">
                        <input type="text" class="form-control" name="keyword" value="<?= $keyword; ?>"
                            placeholder="Cari nama atau judul buku...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col" class="align-middle">#</th>
                                <th scope="col" class="align-middle">Nama Peminjam</th>
                                <th scope="col" class="align-middle">Judul Buku</th>
                                <th scope="col" class="align-middle text-center">Tgl Pinjam</th>
                                <th scope="col" class="align-middle text-center">Tgl Kembali</th>
                                <th scope="col" class="align-middle text-center">Denda</th>
                                <th scope="col" class="align-middle text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_borrowings']) ? $_GET['page_borrowings'] : 1;
                            $i = 1 + (10 * ($page - 1));
                            ?>
                            <?php foreach ($borrowings as $b): ?>
                                <tr>
                                    <th scope="row" class="align-middle">
                                        <?= $i++; ?>
                                    </th>
                                    <td class="align-middle">
                                        <?= $b['nama_peminjam']; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?= $b['judul_buku']; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?= date('d/m/Y', strtotime($b['tgl_pinjam'])); ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?= date('d/m/Y', strtotime($b['tgl_kembali'])); ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        Rp <?= number_format($b['denda'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php if ($b['status'] == 'dipinjam'): ?>
                                            <span class="badge badge-warning p-2">Dipinjam</span>
                                        <?php else: ?>
                                            <span class="badge badge-success p-2">Sudah Kembali</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($borrowings)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data peminjaman.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $pager->links('borrowings', 'bootstrap_pagination') ?>
                </div>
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