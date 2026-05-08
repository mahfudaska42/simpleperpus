<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Daftar Booking Buku
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Manajemen Booking
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded overflow-hidden mt-4">
            <div class="bg-primary p-3">
                <h5 class="text-white mb-0"><i class="fas fa-list me-2"></i> Antrian Booking Buku</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3" width="50">#</th>
                                <th class="py-3">Nama Peminjam</th>
                                <th class="py-3">Judul Buku</th>
                                <th class="py-3 text-center">Tgl Booking</th>
                                <th class="py-3 text-center">Batas Ambil</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td class="px-4 py-3 font-weight-bold">
                                        <?= $i++; ?>
                                    </td>
                                    <td class="py-3">
                                        <?= $b['nama_peminjam']; ?>
                                    </td>
                                    <td class="py-3">
                                        <?= $b['judul_buku']; ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <?= date('d/m/Y H:i', strtotime($b['booking_at'])); ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="badge badge-warning">
                                            <?= date('d/m/Y H:i', strtotime($b['expires_at'])); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <form action="<?= base_url('borrowings/take-booking/' . $b['id']); ?>" method="post"
                                            class="d-inline form-take-booking">
                                            <?= csrf_field(); ?>
                                            <button type="button" class="btn btn-success btn-sm btn-convert">
                                                <i class="fas fa-check me-1"></i> Proses Jadi Pinjam
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($bookings)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Tidak ada antrian booking saat ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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

        $(document).on('click', '.btn-convert', function (e) {
            const form = $(this).closest('.form-take-booking');
            Swal.fire({
                title: 'Konfirmasi Penyerahan',
                text: "Apakah buku ini sudah diserahkan ke siswa dan ingin diubah menjadi transaksi peminjaman?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Proses!',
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