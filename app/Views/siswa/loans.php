<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Peminjaman Saya
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Peminjaman Aktif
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

        <div class="card shadow-sm border-0 rounded overflow-hidden mt-4">
            <div class="bg-warning p-3">
                <h5 class="text-dark mb-0"><i class="fas fa-bookmark me-2"></i> Booking Aktif Anda</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" width="50">#</th>
                                <th class="py-3">Judul Buku</th>
                                <th class="py-3 text-center">Tgl Booking</th>
                                <th class="py-3 text-center">Batas Pengambilan</th>
                                <th class="py-3 text-center">Sisa Waktu</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $j = 1; ?>
                            <?php foreach ($bookings as $bk): ?>
                                <tr>
                                    <td class="px-4 py-3 font-weight-bold"><?= $j++; ?></td>
                                    <td class="py-3">
                                        <div class="font-weight-bold text-dark"><?= $bk['judul_buku']; ?></div>
                                        <small class="text-muted"><?= $bk['penulis']; ?></small>
                                    </td>
                                    <td class="py-3 text-center"><?= date('d/m/Y H:i', strtotime($bk['booking_at'])); ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-pill badge-warning px-3">
                                            <?= date('d/m/Y H:i', strtotime($bk['expires_at'])); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?php
                                        $now = new \DateTime();
                                        $expires = new \DateTime($bk['expires_at']);
                                        $diff = $now->diff($expires);
                                        if ($now < $expires) {
                                            echo $diff->format('%h Jam %i Menit');
                                        } else {
                                            echo '<span class="text-danger">Kadaluarsa</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <form action="<?= base_url('siswa/cancel-booking/' . $bk['book_id']); ?>"
                                            method="post" class="d-inline form-cancel-booking">
                                            <?= csrf_field(); ?>
                                            <button type="button" class="btn btn-danger btn-sm btn-cancel-booking">
                                                Batalkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted small">Anda tidak memiliki booking
                                        aktif.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded overflow-hidden mt-4">
            <div class="bg-primary p-3">
                <h5 class="text-white mb-0"><i class="fas fa-book-open me-2"></i> Buku yang Sedang Anda Pinjam</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" width="50">#</th>
                                <th class="py-3">Judul Buku</th>
                                <th class="py-3 text-center">Tgl Pinjam</th>
                                <th class="py-3 text-center">Tenggat Kembali</th>
                                <th class="py-3 text-center">Denda (Est.)</th>
                                <th class="py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_loans']) ? $_GET['page_loans'] : 1;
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
                                        <span
                                            class="badge badge-pill <?= ($b['denda_sementara'] > 0) ? 'badge-danger' : 'badge-light'; ?> px-3">
                                            <?= date('d/m/Y', strtotime($b['tgl_kembali'])); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?php if ($b['denda_sementara'] > 0): ?>
                                            <span class="text-danger font-weight-bold">Rp
                                                <?= number_format($b['denda_sementara'], 0, ',', '.'); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-success small">Tepat Waktu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-warning px-3 py-2">Sedang Dipinjam</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($borrowings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
                                        Anda tidak memiliki peminjaman aktif saat ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (!empty($borrowings)): ?>
                <div class="card-footer bg-white border-0 py-3">
                    <?= $pager->links('loans', 'bootstrap_pagination') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        // Flash Data Notifications
        <?php if (session()->getFlashdata('pesan')): ?>
            Swal.fire({
                title: 'Berhasil',
                text: "<?= session()->getFlashdata('pesan'); ?>",
                icon: 'success'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                title: 'Gagal',
                text: "<?= session()->getFlashdata('error'); ?>",
                icon: 'error'
            });
        <?php endif; ?>

        // Konfirmasi Pembatalan Booking
        $(document).on('click', '.btn-cancel-booking', function (e) {
            const form = $(this).closest('.form-cancel-booking');
            Swal.fire({
                title: 'Batalkan Booking?',
                text: "Stok buku akan dikembalikan ke perpustakaan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>