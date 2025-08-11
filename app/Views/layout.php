<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= esc($title ?? 'CRUD Karyawan') ?></title>

    <!-- Fonts & Icons (same as Login/Register) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 (global) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --brand: #4f46e5;
            /* indigo-600 */
            --brand-700: #4338ca;
            /* indigo-700 */
            --bg-1: #0ea5e9;
            /* sky-500 */
            --bg-3: #a855f7;
            /* violet-500 */
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
            background: radial-gradient(1200px 800px at 10% -10%, rgba(78, 70, 229, .25), transparent 60%),
                radial-gradient(900px 900px at -10% 110%, rgba(14, 165, 233, .18), transparent 60%),
                linear-gradient(180deg, #0b1020 0%, #0a0d18 100%);
            color: #0f172a;
        }

        .navbar-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, .85) !important;
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .10);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .2px;
            background: linear-gradient(135deg, var(--brand), var(--brand-700));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand), var(--brand-700));
            border: 0;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
        }

        .btn-outline-brand {
            border-color: var(--brand);
            color: var(--brand);
        }

        .btn-outline-brand:hover {
            background: var(--brand);
            color: #fff
        }

        .content-wrap {
            padding: 24px;
        }

        .container-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(0, 0, 0, .06);
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .12);
        }

        footer {
            color: #cbd5e1;
            font-size: .9rem;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-glass px-3">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/employee">
                <span class="d-inline-grid place-items-center rounded-3"
                    style="width:34px;height:34px;background:linear-gradient(135deg,var(--bg-1),var(--bg-3)); color:#fff"><i
                        class="bi bi-people-fill"></i></span>
                <span><?= esc($brand ?? 'CRUD Karyawan') ?></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent"
                aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/employee">Karyawan</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <span class="text-muted small d-none d-md-inline">Hai,
                            <?= esc(session()->get('username') ?? 'User') ?></span>
                        <a href="/logout" class="btn btn-outline-brand"><i class="bi bi-box-arrow-right me-1"></i>
                            Logout</a>
                    <?php else: ?>
                        <a href="/login" class="btn btn-outline-brand"><i class="bi bi-box-arrow-in-right me-1"></i>
                            Login</a>
                        <a href="/register" class="btn btn-brand">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="content-wrap container">
        <!-- Optional global card wrapper; remove if pages already wrap content -->
        <div class="container-card">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="container py-4 text-center">
        <div>© <?= date('Y') ?> <?= esc($brand ?? 'CRUD Karyawan') ?> • Dibuat dengan ❤</div>
    </footer>

    <!-- JQuery (if needed by pages) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global SweetAlert flash handler (works with CI session flash) -->
    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= session()->getFlashdata('success') ?>', timer: 1500, showConfirmButton: false });
        <?php elseif (session()->getFlashdata('error')): ?>
            Swal.fire({ icon: 'error', title: 'Gagal', text: '<?= session()->getFlashdata('error') ?>' });
        <?php endif ?>
    </script>
</body>

</html>