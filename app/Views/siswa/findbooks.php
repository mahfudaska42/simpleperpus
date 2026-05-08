<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Cari Buku
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Cari Buku
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12">
        <div class="row mb-3 mt-4">
            <div class="col-md-6">
                <h4 class="fw-bold">Temukan Buku Favoritmu</h4>
            </div>
            <div class="col-md-6">
                <form action="" method="get" class="d-flex justify-content-end">
                    <div class="input-group w-75">
                        <input type="text" class="form-control" placeholder="Cari judul atau penulis..." name="keyword"
                            value="<?= $keyword; ?>">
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
                                <th scope="col" class="align-middle text-center">Foto</th>
                                <th scope="col" class="align-middle">Judul</th>
                                <th scope="col" class="align-middle">Penulis</th>
                                <th scope="col" class="align-middle text-center">Stok</th>
                                <th scope="col" class="align-middle text-center">Status</th>
                                <th scope="col" class="align-middle text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_books']) ? $_GET['page_books'] : 1;
                            $i = 1 + (10 * ($page - 1));
                            ?>
                            <?php foreach ($books as $b): ?>
                                <tr>
                                    <th scope="row" class="align-middle">
                                        <?= $i++; ?>
                                    </th>
                                    <td class="align-middle text-center">
                                        <?php if ($b['foto']): ?>
                                            <img src="<?= base_url('img/' . $b['foto']); ?>" alt="" class="img-thumbnail"
                                                width="80">
                                        <?php else: ?>
                                            <i class="fas fa-book fa-3x primary-text"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?= $b['judul']; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?= $b['penulis']; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?= $b['stock']; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php if (in_array($b['id'], $bookedBookIds)): ?>
                                            <span class="badge badge-warning p-2">Sudah Dibooking</span>
                                        <?php elseif ($b['stock'] > 0): ?>
                                            <span class="badge badge-success p-2">Tersedia</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger p-2">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <?php if (in_array($b['id'], $bookedBookIds)): ?>
                                            <form action="<?= base_url('siswa/cancel-booking/' . $b['id']); ?>" method="post"
                                                class="d-inline form-cancel-booking">
                                                <?= csrf_field(); ?>
                                                <button type="button" class="btn btn-danger btn-sm btn-cancel-booking">
                                                    Batalkan Booking
                                                </button>
                                            </form>
                                        <?php elseif ($b['stock'] > 0): ?>
                                            <form action="<?= base_url('siswa/book/' . $b['id']); ?>" method="post"
                                                class="d-inline form-booking">
                                                <?= csrf_field(); ?>
                                                <button type="button" class="btn btn-primary btn-sm btn-booking">
                                                    Booking Buku
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Tidak Tersedia</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($books)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Maaf, buku tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $pager->links('books', 'bootstrap_pagination') ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        // Notifikasi Flash Data
        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                title: 'Gagal',
                text: "<?= session()->getFlashdata('error'); ?>",
                icon: 'error'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('pesan')): ?>
            Swal.fire({
                title: 'Berhasil',
                text: "<?= session()->getFlashdata('pesan'); ?>",
                icon: 'success'
            });
        <?php endif; ?>

        // Konfirmasi Booking
        $(document).on('click', '.btn-booking', function (e) {
            const form = $(this).closest('.form-booking');
            Swal.fire({
                title: 'Konfirmasi Booking',
                text: "Ingin membooking buku ini? Stok akan berkurang otomatis.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Booking!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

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