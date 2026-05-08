<?= $this->extend('layout/dashboard') ?>

<?= $this->section('title') ?>
Daftar Anggota
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Daftar Anggota
<?= $this->endSection() ?>

<?= $this->section('dashboard_content') ?>
<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="flash-data" data-flashdata="<?= session()->getFlashdata('pesan'); ?>"></div>
        <?php endif; ?>

        <div class="row mb-3 mt-4">
            <div class="col-md-6">
                <a href="<?= base_url('members/create'); ?>" class="btn btn-primary">Tambah Anggota</a>
            </div>
            <div class="col-md-6">
                <form action="" method="get" class="d-flex justify-content-end">
                    <div class="input-group w-50">
                        <input type="text" class="form-control" placeholder="Cari anggota..." name="keyword"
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
                                <th scope="col" class="align-middle">Nama</th>
                                <th scope="col" class="align-middle">Username</th>
                                <th scope="col" class="align-middle">Alamat</th>
                                <th scope="col" class="align-middle text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $page = isset($_GET['page_members']) ? $_GET['page_members'] : 1;
                            $i = 1 + (10 * ($page - 1));
                            ?>
                            <?php foreach ($members as $m): ?>
                                <tr>
                                    <th scope="row" class="align-middle">
                                        <?= $i++; ?>
                                    </th>
                                    <td class="align-middle">
                                        <?= $m['nama']; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?= $m['username']; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?= $m['alamat']; ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="<?= base_url('members/edit/' . $m['id']); ?>"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?= base_url('members/' . $m['id']); ?>" method="post"
                                            class="d-inline form-hapus">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="button" class="btn btn-danger btn-sm btn-hapus">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($members)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= $pager->links('members', 'bootstrap_pagination') ?>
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

        $(document).on('click', '.btn-hapus', function () {
            const form = $(this).closest('.form-hapus');
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data anggota akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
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