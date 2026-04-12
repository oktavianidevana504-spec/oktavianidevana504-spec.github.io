<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/controller/userController.php';

$error = null;
if (isset($conn)) {
    $userCtrl = new UserController($conn);
    $error = $userCtrl->login();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="text-center fw-bold">Login System</h2>
                        <p class="text-center text-muted">Aplikasi Peminjaman Sepeda</p>

                        <?php if ($error): ?>
                            <div class="alert alert-danger small py-2"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">EMAIL</label>
                                <input type="email" name="email" class="form-control" required placeholder="Masukan Email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">PASSWORD</label>
                                <input type="password" name="password" class="form-control" required placeholder="Password">
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100">Login Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>