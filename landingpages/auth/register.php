<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rental PS EON</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="auth-container">
        <!-- Floating Icons Background -->
        <i class="fas fa-gamepad floating-icon icon-ps-1"></i>
        <i class="fas fa-gamepad floating-icon icon-ps-2"></i>
        <i class="fas fa-futbol floating-icon icon-ball-1"></i>
        <i class="fas fa-basketball-ball floating-icon icon-ball-2"></i>
        <i class="fas fa-gun floating-icon icon-gun-1"></i>
        <i class="fas fa-crosshairs floating-icon icon-gun-2"></i>
        <i class="fas fa-car floating-icon icon-car-1"></i>
        <i class="fas fa-motorcycle floating-icon icon-car-2"></i>
        <i class="fas fa-gamepad floating-icon icon-controller-1"></i>
        <i class="fas fa-headset floating-icon icon-controller-2"></i>

        <!-- Stars effect -->
        <div class="star" style="width: 2px; height: 2px; top: 15%; left: 20%;"></div>
        <div class="star" style="width: 3px; height: 3px; top: 35%; left: 85%;"></div>
        <div class="star" style="width: 1px; height: 1px; top: 70%; left: 10%;"></div>
        <div class="star" style="width: 2px; height: 2px; top: 85%; left: 75%;"></div>
        <div class="star" style="width: 1.5px; height: 1.5px; top: 50%; left: 45%;"></div>
        <div class="star" style="width: 2px; height: 2px; top: 25%; left: 60%;"></div>
        <div class="star" style="width: 1px; height: 1px; top: 65%; left: 35%;"></div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="auth-card">
                        <div class="auth-card-header">
                            <div class="auth-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h4>Daftar Akun Baru</h4>
                            <p>Bergabunglah bersama kami</p>
                        </div>

                        <div class="auth-card-body">
                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert-custom">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php
                                    if ($_GET['error'] == 'username_exists') {
                                        echo "Username sudah digunakan! Silakan pilih username lain.";
                                    } elseif ($_GET['error'] == 'empty_fields') {
                                        echo "Semua field harus diisi!";
                                    } elseif ($_GET['error'] == 'register_failed') {
                                        echo "Registrasi gagal! Silakan coba lagi.";
                                    } elseif ($_GET['error'] == 'password_short') {
                                        echo "Password minimal 6 karakter!";
                                    } elseif ($_GET['error'] == 'password_mismatch') {
                                        echo "Password dan konfirmasi password tidak cocok!";
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="register_proses.php" id="registerForm">
                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-user me-2"></i>Nama Lengkap
                                    </label>
                                    <input type="text" name="nama" class="form-control auth-form-control"
                                        placeholder="Masukkan nama lengkap" required autofocus>
                                </div>

                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-user-tag me-2"></i>Username
                                    </label>
                                    <input type="text" name="username" class="form-control auth-form-control"
                                        placeholder="Pilih username" required>
                                    <small class="text-muted" style="color: #8b93b8 !important; font-size: 0.75rem;">
                                        <i class="fas fa-info-circle me-1"></i>Username akan digunakan untuk login
                                    </small>
                                </div>

                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-lock me-2"></i>Password
                                    </label>
                                    <div class="password-wrapper">
                                        <input type="password" name="password" id="password" class="form-control auth-form-control"
                                            placeholder="Minimal 6 karakter" required>
                                        <button type="button" class="toggle-password" data-target="password">
                                            <i class="fas fa-eye-slash"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted" style="color: #8b93b8 !important; font-size: 0.75rem;">
                                        <i class="fas fa-info-circle me-1"></i>Password minimal 6 karakter
                                    </small>
                                </div>

                                <div class="auth-form-group">
                                    <label>
                                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Password
                                    </label>
                                    <div class="password-wrapper">
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control auth-form-control"
                                            placeholder="Ulangi password" required>
                                        <button type="button" class="toggle-password" data-target="confirm_password">
                                            <i class="fas fa-eye-slash"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-auth">
                                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                </button>

                                <div class="auth-link">
                                    Sudah punya akun?
                                    <a href="login.php">
                                        <i class="fas fa-sign-in-alt me-1"></i>Login Sekarang
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Function
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        });

        // Password match validation before submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;

            if (password !== confirm) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
            } else if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
            }
        });

        // Real-time password match indicator (optional)
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');

        function checkPasswordMatch() {
            if (confirmInput.value.length > 0) {
                if (passwordInput.value !== confirmInput.value) {
                    confirmInput.style.borderColor = '#ff6b6b';
                } else {
                    confirmInput.style.borderColor = '#6bcf7f';
                }
            } else {
                confirmInput.style.borderColor = 'rgba(102, 126, 234, 0.3)';
            }
        }

        passwordInput.addEventListener('input', checkPasswordMatch);
        confirmInput.addEventListener('input', checkPasswordMatch);
    </script>
</body>

</html>