<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <a href="/employee/create" class="btn btn-primary mb-3">Tambah Karyawan</a>
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Fullname</th>
                <th>Position</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><?= esc($emp['fullname']) ?></td>
                    <td><?= esc($emp['position']) ?></td>
                    <td><?= esc($emp['gender']) ?></td>
                    <td>
                        <a href="/employee/edit/<?= $emp['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $emp['id'] ?>">Hapus</button>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('.btn-delete').click(function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = '/employee/delete/' + id;
            }
        });
    });
</script>

<?= $this->endSection() ?>
