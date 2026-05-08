<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Data Pengembalian
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Data Pengembalian
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <div class="row mb-3 mt-4">
            <div class="col-md-6 offset-md-6">
                <form action="" method="get" class="d-flex justify-content-end">
                    <div class="input-group w-75">
                        <input type="text" class="form-control" name="keyword" value="<?= $keyword; ?>"
                            placeholder="Cari peminjam atau buku...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded mt-2">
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
                                <th scope="col" class="align-middle text-center">Denda (Est.)</th>
                                <th scope="col" class="align-middle text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_returns']) ? $_GET['page_returns'] : 1;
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
                                        <?php if ($b['denda_sementara'] > 0): ?>
                                            <span class="text-danger fw-bold">Rp
                                                <?= number_format($b['denda_sementara'], 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="text-success">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <form action="<?= base_url('borrowings/return/' . $b['id']); ?>" method="post"
                                            class="d-inline form-kembali">
                                            <?= csrf_field(); ?>
                                            <button type="button" class="btn btn-success btn-sm btn-kembali">
                                                <i class="fas fa-check-circle me-1"></i> Kembalikan Buku
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($borrowings)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Tidak ada buku yang sedang dipinjam
                                        (semua sudah dikembalikan).</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $pager->links('returns', 'bootstrap_pagination') ?>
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
                title: 'Transaksi Berhasil',
                text: flashData,
                icon: 'success',
                confirmButtonColor: '#3085d6'
            });
        }

        $(document).on('click', '.btn-kembali', function (e) {
            const form = $(this).closest('.form-kembali');

            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                text: "Apakah Anda yakin buku ini sudah dikembalikan dengan benar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Sudah Kembali!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>