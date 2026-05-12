<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MMO Internship</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <div class="login-box">
            <div style="text-align: center; margin-bottom: 40px;">
                <img src="<?= base_url('mmo.png') ?>" alt="MMO Internship Logo" style="max-width: 200px; height: auto;">
            </div>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert">
                    <i class="fi fi-rr-info"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; justify-content: center; padding: 14px;">Masuk ke Sistem</button>
            </form>
            
            <p style="text-align: center; margin-top: 30px; color: var(--text-secondary); font-size: 0.85rem;">
                Sistem Absensi & Penugasan<br>versi 1.0.0
            </p>
        </div>
    </div>

</body>
</html>
