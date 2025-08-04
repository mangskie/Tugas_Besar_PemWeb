
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
        <a class="navbar-brand" href="/">CRUD Karyawan</a>
        <div class="ms-auto">
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="/logout" class="btn btn-danger">Logout</a>
            <?php endif; ?>
        </div>
    </nav>
    <?= $this->renderSection('content') ?>
</body>

</html>
