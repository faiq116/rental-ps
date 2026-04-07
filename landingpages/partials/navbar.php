<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg sticky-top navbar-custom">
    <div class="container">

        <a class="navbar-brand navbar-brand-custom" href="index.php">
            🎮 Rental PS EON
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" style="border-color: #667eea;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="daftar_ps.php">
                        <i class="fas fa-gamepad me-1"></i>PlayStation
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-link-custom" href="https://www.instagram.com/adiwinata208/?hl=en" target="_blank">
                        <i class="fab fa-instagram me-1"></i>Kontak
                    </a>
                </li>

                <?php if (isset($_SESSION['id_user'])): ?>

                    <!-- Jika sudah login -->
                    <li class="nav-item dropdown">
                        <a class="btn btn-user-dropdown dropdown-toggle ms-3" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?= $_SESSION['username']; ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-custom dropdown-menu-end">

                            <li>
                                <a class="dropdown-item dropdown-item-custom" href="profil.php">
                                    <i class="fas fa-user me-2"></i>Profil
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider dropdown-divider-custom">
                            </li>

                            <li>
                                <a class="dropdown-item dropdown-item-custom btn-logout" href="auth/logout.php"
                                    onclick="return confirm('Yakin ingin logout?')">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>

                        </ul>
                    </li>

                <?php else: ?>

                    <!-- Jika belum login -->
                    <li class="nav-item">
                        <a class="btn btn-login ms-3" href="auth/login.php">
                            <i class="fas fa-key me-1"></i>Login
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>