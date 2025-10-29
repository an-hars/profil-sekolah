<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow-sm border-0 rounded-3 mx-auto login-container">
            <div class="card-body p-4 p-sm-5">
                <h3 class="card-title text-center mb-4">Admin Login</h3>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= route_to('admin.login') ?>" method="post">
                    <?= csrf_field() ?> 
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="login" name="login" placeholder="Username atau Email" value="<?= old('login') ?>" required>
                        <label for="login">Username atau Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">Login</button>
                    </div>
                </form>

                <div class="text-center small text-secondary pt-3 mt-3 border-top">
                    Belum punya akun admin? 
                    <a href="<?= route_to('admin.register') ?>" class="fw-bold text-decoration-none">Daftar di sini</a>
                </div>
                </div>
        </div>
    </div>
</body>
</html>