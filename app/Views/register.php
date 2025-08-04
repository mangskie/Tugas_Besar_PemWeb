<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 bg-white p-4 rounded shadow">
            <h4 class="text-center mb-4">Register</h4>
            <form action="/auth/register" method="post">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button class="btn btn-success w-100">Register</button>
            </form>
            <p class="text-center mt-3"><a href="/login">Sudah punya akun?</a></p>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire('Sukses!', '<?= session()->getFlashdata('success') ?>', 'success');
    <?php elseif (session()->getFlashdata('error')): ?>
        Swal.fire('Gagal!', '<?= session()->getFlashdata('error') ?>', 'error');
    <?php endif ?>
</script>

</body>
</html>
