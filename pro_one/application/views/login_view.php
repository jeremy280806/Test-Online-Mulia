<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Tagihan Mulia Industry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="container" style="max-width: 400px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3 text-center">Login Sistem Tagihan</h4>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>
            <form action="<?= site_url('auth/login') ?>" method="post">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <hr>
            <small class="text-muted">
                Akun Uji (Password: <b>password</b>):<br>
                - Mulia Industry: <code>admin_mulia</code><br>
                - Vendor 1: <code>vendor1</code> | Vendor 2: <code>vendor2</code>
            </small>
        </div>
    </div>
</div>
</body>
</html>