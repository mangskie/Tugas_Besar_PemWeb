<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Edit Data Karyawan</h2>
    <form method="post" action="/employee/update/<?= $employee['id'] ?>">
        <div class="mb-3">
            <label for="fullname" class="form-label">Fullname</label>
            <input type="text" name="fullname" class="form-control" value="<?= esc($employee['fullname']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" name="position" class="form-control" value="<?= esc($employee['position']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Male" <?= $employee['gender'] === 'Male' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Female" <?= $employee['gender'] === 'Female' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/employee" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->endSection() ?>
