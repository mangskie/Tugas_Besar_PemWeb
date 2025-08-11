<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            /* Keep colors in sync with Login page */
            --brand: #4f46e5;
            /* indigo-600 */
            --brand-700: #4338ca;
            /* indigo-700 */
            --bg-1: #0ea5e9;
            /* sky-500 */
            --bg-2: #22c55e;
            /* green-500 */
            --bg-3: #a855f7;
            /* violet-500 */
        }

        html,
        body {
            height: 100%
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji";
            background: radial-gradient(1200px 800px at 10% -10%, rgba(78, 70, 229, .25), transparent 60%),
                radial-gradient(900px 600px at 110% 10%, rgba(34, 197, 94, .20), transparent 60%),
                radial-gradient(900px 900px at -10% 110%, rgba(14, 165, 233, .18), transparent 60%),
                linear-gradient(180deg, #0b1020 0%, #0a0d18 100%);
            color: #0f172a;
        }

        .auth-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px
        }

        .card-auth {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
            overflow: hidden;
        }

        .card-auth .inner {
            background: rgba(255, 255, 255, .8);
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .5rem .85rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: .9rem;
            color: #fff;
            background: linear-gradient(135deg, var(--brand), var(--brand-700));
            box-shadow: 0 8px 24px rgba(79, 70, 229, .35);
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, .12);
        }

        .form-control:focus {
            border-color: rgba(79, 70, 229, .5);
            box-shadow: 0 0 0 .25rem rgba(79, 70, 229, .15);
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand), var(--brand-700));
            border: 0;
            color: #fff;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-brand:hover {
            filter: brightness(1.05)
        }

        .small-link {
            color: #475569
        }

        .small-link:hover {
            color: #0f172a
        }

        .floating-label {
            position: relative;
        }

        .floating-label input {
            padding-top: 1.1rem;
            padding-bottom: .6rem;
        }

        .floating-label label {
            position: absolute;
            left: .95rem;
            top: .65rem;
            font-size: .8rem;
            color: #64748b;
        }

        .logo-circle {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--bg-1), var(--bg-3));
            color: #fff;
            box-shadow: 0 10px 30px rgba(168, 85, 247, .35);
        }
    </style>
</head>

<body>
    <div class="auth-shell">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                    <div class="card-auth">
                        <div class="p-4 p-md-5 inner">
                            <!-- Header -->
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="logo-circle">
                                    <i class="bi bi-person-plus-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="brand-badge">Create account</div>
                                    <h1 class="h4 mt-2 mb-0">Daftar Akun Baru</h1>
                                    <p class="text-muted mb-0">Gabung dan mulai gunakan aplikasi.</p>
                                </div>
                            </div>

                            <!-- Form -->
                            <form action="/auth/register" method="post" class="needs-validation" novalidate>
                                <div class="floating-label mb-3">
                                    <label for="username">Username</label>
                                    <input type="text" id="username" name="username" class="form-control"
                                        placeholder="username" required />
                                    <div class="invalid-feedback">Username wajib diisi.</div>
                                </div>

                                <div class="floating-label mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="name@domain.com" required />
                                    <div class="invalid-feedback">Email wajib diisi dan harus valid.</div>
                                </div>

                                <div class="mb-3 position-relative">
                                    <div class="floating-label">
                                        <label for="password">Password</label>
                                        <input type="password" id="password" name="password" class="form-control"
                                            placeholder="••••••••" minlength="6" required />
                                        <div class="invalid-feedback">Minimal 6 karakter.</div>
                                    </div>
                                    <button type="button"
                                        class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
                                        id="togglePwd" aria-label="Toggle password"
                                        style="border:none; background:transparent">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <div class="mb-3 position-relative">
                                    <div class="floating-label">
                                        <label for="password_confirmation">Konfirmasi Password</label>
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="form-control" placeholder="••••••••" minlength="6" required />
                                        <div class="invalid-feedback" id="confirmFeedback">Konfirmasi password harus
                                            sama.</div>
                                    </div>
                                    <button type="button"
                                        class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
                                        id="togglePwd2" aria-label="Toggle password confirm"
                                        style="border:none; background:transparent">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        Saya setuju dengan <a href="/terms" class="text-decoration-none">Syarat &
                                            Ketentuan</a>
                                    </label>
                                    <div class="invalid-feedback">Harap setujui syarat & ketentuan.</div>
                                </div>

                                <button class="btn btn-brand w-100 py-2">Daftar</button>
                            </form>

                            <!-- Footer -->
                            <p class="text-center mt-4 mb-0 small">
                                Sudah punya akun? <a class="small-link text-decoration-none" href="/login">Masuk di
                                    sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery (optional for your SweetAlert sample) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // SweetAlert Flash message (PHP session flash)
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire('Sukses!', '<?= session()->getFlashdata('success') ?>', 'success');
        <?php elseif (session()->getFlashdata('error')): ?>
            Swal.fire('Gagal!', '<?= session()->getFlashdata('error') ?>', 'error');
        <?php endif ?>

            // Client-side validation + confirm password check
            (function () {
                'use strict'
                const form = document.querySelector('.needs-validation');
                const pwd = document.getElementById('password');
                const pwd2 = document.getElementById('password_confirmation');
                const confirmFeedback = document.getElementById('confirmFeedback');

                const validateConfirm = () => {
                    if (pwd2.value && pwd.value !== pwd2.value) {
                        pwd2.setCustomValidity('not-match');
                        confirmFeedback.textContent = 'Konfirmasi password harus sama.';
                    } else {
                        pwd2.setCustomValidity('');
                        confirmFeedback.textContent = 'Baik.';
                    }
                }

                pwd.addEventListener('input', validateConfirm);
                pwd2.addEventListener('input', validateConfirm);

                form.addEventListener('submit', function (event) {
                    validateConfirm();
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated')
                }, false);
            })()

        // Password toggles
        const toggle = document.getElementById('togglePwd');
        const toggle2 = document.getElementById('togglePwd2');
        const pwd = document.getElementById('password');
        const pwd2 = document.getElementById('password_confirmation');

        const swapIcon = (btn, input) => {
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.innerHTML = isText ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        }

        toggle?.addEventListener('click', () => swapIcon(toggle, pwd));
        toggle2?.addEventListener('click', () => swapIcon(toggle2, pwd2));
    </script>
</body>

</html>