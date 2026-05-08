<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Riwayat Peminjaman
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Riwayat Transaksi
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12 mt-4">
        <div class="row mb-3">
            <div class="col-md-6 offset-md-6">
                <form action="" method="get" class="d-flex justify-content-end">
                    <div class="input-group w-75">
                        <input type="text" class="form-control" name="keyword" value="<?= $keyword; ?>"
                            placeholder="Cari judul buku...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded overflow-hidden">
            <div class="bg-secondary p-3">
                <h5 class="text-white mb-0"><i class="fas fa-history me-2"></i> Semua Riwayat Peminjaman Buku</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" width="50">#</th>
                                <th class="py-3">Judul Buku</th>
                                <th class="py-3 text-center">Tgl Pinjam</th>
                                <th class="py-3 text-center">Tgl Kembali</th>
                                <th class="py-3 text-center">Denda</th>
                                <th class="py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_history']) ? $_GET['page_history'] : 1;
                            $i = 1 + (10 * ($page - 1));
                            ?>
                            <?php foreach ($borrowings as $b): ?>
                                <tr>
                                    <td class="px-4 py-3 font-weight-bold">
                                        <?= $i++; ?>
                                    </td>
                                    <td class="py-3">
                                        <div class="font-weight-bold text-dark">
                                            <?= $b['judul_buku']; ?>
                                        </div>
                                        <small class="text-muted">
                                            <?= $b['penulis']; ?>
                                        </small>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?= date('d/m/Y', strtotime($b['tgl_pinjam'])); ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?= date('d/m/Y', strtotime($b['tgl_kembali'])); ?>
                                    </td>
                                    <td class="py-3 text-center text-danger font-weight-bold">
                                        Rp
                                        <?= number_format($b['denda'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?php if ($b['status'] == 'dipinjam'): ?>
                                            <span class="badge badge-warning px-3 py-2">Dipinjam</span>
                                        <?php else: ?>
                                            <span class="badge badge-success px-3 py-2">Sudah Kembali</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($borrowings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        Belum ada riwayat transaksi.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (!empty($borrowings)): ?>
                <div class="card-footer bg-white border-0 py-3">
                    <?= $pager->links('history', 'bootstrap_pagination') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>