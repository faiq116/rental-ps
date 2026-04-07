<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peminjam - Rental PS EON</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="auth-card">
                        <div class="auth-card-header">
                            <div class="auth-icon">
                                <i class="fas fa-gamepad"></i>
                            </div>
                            <h4>Selamat Datang Kembali!</h4>
                            <p>Login untuk memesan PlayStation</p>
                        </div>

                        <div class="auth-card-body">
                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert-custom">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php
                                    if ($_GET['error'] == 'invalid') {
                                        echo "Username atau password salah!";
                                    } elseif ($_GET['error'] == 'login_dulu') {
                                        echo "Silakan login terlebih dahulu!";
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="proses_login.php">
                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-user me-2"></i>Username
                                    </label>
                                    <input type="text" name="username" class="form-control auth-form-control"
                                        placeholder="Masukkan username" required autofocus>
                                </div>

                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-lock me-2"></i>Password
                                    </label>
                                    <input type="password" name="password" class="form-control auth-form-control"
                                        placeholder="Masukkan password" required>
                                </div>

                                <button type="submit" class="btn btn-auth">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>

                                <div class="auth-link">
                                    Belum punya akun?
                                    <a href="register.php">
                                        <i class="fas fa-user-plus me-1"></i>Daftar Sekarang
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>