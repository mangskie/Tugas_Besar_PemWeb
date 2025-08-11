<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --brand: #4f46e5;
        --brand-700: #4338ca;
    }

    .header-strip {
        background: linear-gradient(135deg, rgba(79, 70, 229, .12), rgba(67, 56, 202, .10));
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 14px;
        padding: 14px 16px;
    }

    .card-glass {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, .92);
        border: 1px solid rgba(0, 0, 0, .06);
        border-radius: 18px;
        box-shadow: 0 18px 50px rgba(0, 0, 0, .12);
    }

    .btn-brand {
        background: linear-gradient(135deg, var(--brand), var(--brand-700));
        border: 0;
        color: #fff;
        font-weight: 600;
        border-radius: 12px;
    }

    .btn-brand:hover {
        filter: brightness(1.05)
    }

    .floating-label {
        position: relative;
    }

    .floating-label input,
    .floating-label select {
        padding-top: 1.1rem;
        padding-bottom: .6rem;
        border-radius: 12px;
    }

    .floating-label label {
        position: absolute;
        left: .95rem;
        top: .55rem;
        font-size: .8rem;
        color: #64748b;
    }

    .muted {
        color: #64748b
    }
</style>

<div class="container py-3">
    <div class="header-strip d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square"></i>
            <strong class="me-2 mb-0">Edit Data Karyawan</strong>
            <span class="text-muted">Perbarui informasi berikut</span>
        </div>
        <div class="small text-muted d-none d-sm-block">Edit</div>
    </div>

    <div class="card-glass p-3 p-md-4">
        <form method="post" action="/employee/update/<?= $employee['id'] ?>" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <!-- If using CI4 method spoofing for PUT: uncomment next line -->
            <!-- <input type="hidden" name="_method" value="PUT"> -->

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="floating-label">
                        <label for="fullname">Fullname</label>
                        <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Nama lengkap"
                            value="<?= esc($employee['fullname']) ?>" required>
                        <div class="invalid-feedback">Fullname wajib diisi.</div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="floating-label">
                        <label for="position">Position</label>
                        <input type="text" id="position" name="position" class="form-control" placeholder="Jabatan"
                            value="<?= esc($employee['position']) ?>" required>
                        <div class="invalid-feedback">Position wajib diisi.</div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-12">
                    <div class="floating-label">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="" disabled>-- Pilih --</option>
                            <option value="Male" <?= ($employee['gender'] === 'Male') ? 'selected' : '' ?>>Laki-laki
                            </option>
                            <option value="Female" <?= ($employee['gender'] === 'Female') ? 'selected' : '' ?>>Perempuan
                            </option>
                        </select>
                        <div class="invalid-feedback">Pilih gender.</div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-brand px-4"><i class="bi bi-check2-circle me-1"></i>
                        Update</button>
                    <a href="/employee" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>
                        Kembali</a>
                    <button type="button" id="btnDelete" class="btn btn-outline-danger ms-auto"
                        data-id="<?= $employee['id'] ?>"><i class="bi bi-trash me-1"></i> Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Client-side validation
    (function () {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Delete shortcut from edit page
    document.getElementById('btnDelete')?.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        Swal.fire({
            title: 'Hapus karyawan ini?',
            text: 'Tindakan tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444'
        }).then(res => { if (res.isConfirmed) { window.location.href = '/employee/delete/' + id; } });
    });

    // Title-case fullname on blur
    document.getElementById('fullname')?.addEventListener('blur', function () {
        this.value = this.value.split(' ').filter(Boolean).map(s => s.charAt(0).toUpperCase() + s.slice(1).toLowerCase()).join(' ');
    });
</script>

<?= $this->endSection() ?>