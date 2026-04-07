<?php
session_start();
include "../backend/app.php";

$id = mysqli_real_escape_string($connect, $_GET['id']);

$data = mysqli_query($connect, "SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header("Location: daftar_ps.php");
    exit();
}

// Cek status login untuk menentukan tampilan tombol
$isLoggedIn = isset($_SESSION['id_user']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['nama_barang']); ?> - Rental PS EON</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <div class="container py-5">

        <!-- Breadcrumb -->
        <div class="breadcrumb-custom mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="daftar_ps.php"><i class="fas fa-gamepad me-1"></i>PlayStation</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($row['nama_barang']); ?></li>
                </ol>
            </nav>
        </div>

        <!-- Detail Card -->
        <div class="detail-card">
            <div class="row g-0">
                <!-- Image Column -->
                <div class="col-md-6">
                    <img src="../storage/barang/<?php echo htmlspecialchars($row['foto']); ?>"
                        alt="<?php echo htmlspecialchars($row['nama_barang']); ?>"
                        class="detail-image img-fluid"
                        style="height: 100%; object-fit: cover; min-height: 300px;">
                </div>

                <!-- Info Column -->
                <div class="col-md-6">
                    <div class="detail-info">
                        <h1 class="detail-title">
                            <i class="fas fa-gamepad me-2"></i>
                            <?php echo htmlspecialchars($row['nama_barang']); ?>
                        </h1>

                        <div class="detail-description">
                            <?php
                            if (!empty($row['deskripsi'])) {
                                echo nl2br(htmlspecialchars($row['deskripsi']));
                            } else {
                                echo "PlayStation siap menemani sesi gaming Anda.";
                            }
                            ?>
                        </div>

                        <div class="price-card">
                            <span class="price-label"><i class="fas fa-tag me-1"></i>Harga Sewa</span>
                            <span class="price-value">Rp <?php echo number_format($row['harga_per_jam']); ?></span>
                            <span class="price-perhour">/ jam</span>
                        </div>

                        <div class="status-card">
                            <span class="status-label"><i class="fas fa-info-circle me-1"></i>Status</span>
                            <div class="status-value">
                                <i class="fas fa-check-circle me-1"></i>Tersedia
                            </div>
                        </div>

                        <!-- TOMBOL SEWA ATAU LOGIN -->
                        <?php if ($isLoggedIn): ?>
                            <!-- Jika sudah login, tampilkan tombol sewa -->
                            <button class="btn btn-rent" data-bs-toggle="modal" data-bs-target="#modalSewa">
                                <i class="fas fa-shopping-cart me-2"></i>Sewa Sekarang
                            </button>
                        <?php else: ?>
                            <!-- Jika belum login, tampilkan tombol login -->
                            <a href="auth/login.php" class="btn btn-login-required">
                                <i class="fas fa-sign-in-alt me-2"></i>Login Dahulu untuk Sewa
                            </a>
                            <p class="help-text mt-2" style="color: #ff6b6b; font-size: 0.85rem;">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Silakan login terlebih dahulu untuk menyewa PlayStation
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL SEWA (hanya tampil jika sudah login) -->
    <?php if ($isLoggedIn): ?>
        <div class="modal fade" id="modalSewa" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-content-custom">

                    <div class="modal-header modal-header-custom">
                        <h5 class="modal-title">
                            <i class="fas fa-shopping-cart me-2"></i>Sewa <?php echo htmlspecialchars($row['nama_barang']); ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="POST" action="proses_pinjam.php" onsubmit="return validateForm()">
                        <div class="modal-body modal-body-custom">
                            <input type="hidden" name="id_barang" value="<?php echo $row['id_barang']; ?>">
                            <input type="hidden" name="id_user" value="<?php echo $_SESSION['id_user']; ?>">

                            <div class="mb-3">
                                <label class="form-label-white">
                                    <i class="fas fa-gamepad me-2"></i>Barang
                                </label>
                                <input type="text" class="form-control form-control-custom"
                                    value="<?php echo htmlspecialchars($row['nama_barang']); ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-white">
                                    <i class="fas fa-tag me-2"></i>Harga / Jam
                                </label>
                                <input type="text" class="form-control form-control-custom"
                                    value="Rp <?php echo number_format($row['harga_per_jam']); ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-white">
                                    <i class="fas fa-clock me-2"></i>Durasi Sewa (Jam)
                                </label>
                                <input type="number" name="durasi_jam" id="durasi_jam"
                                    class="form-control form-control-custom"
                                    min="1" max="24" required>
                                <small class="help-text">
                                    <i class="fas fa-info-circle me-1"></i>Maksimal 24 jam per sesi
                                </small>
                            </div>

                            <div class="mb-3" id="totalHargaContainer" style="display: none;">
                                <label class="form-label-white">
                                    <i class="fas fa-calculator me-2"></i>Total Harga
                                </label>
                                <div class="total-price-card">
                                    <span class="price-value" id="totalHarga">Rp 0</span>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer modal-footer-custom">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn btn-rent">
                                <i class="fas fa-check-circle me-2"></i>Konfirmasi Sewa
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php include "partials/footer.php"; ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Hitung total harga otomatis
        const hargaPerJam = <?php echo $row['harga_per_jam']; ?>;
        const durasiInput = document.getElementById('durasi_jam');
        const totalContainer = document.getElementById('totalHargaContainer');
        const totalHargaSpan = document.getElementById('totalHarga');

        function updateTotalHarga() {
            let durasi = parseInt(durasiInput.value);
            if (durasi > 0 && !isNaN(durasi)) {
                let total = hargaPerJam * durasi;
                totalHargaSpan.innerHTML = 'Rp ' + total.toLocaleString('id-ID');
                totalContainer.style.display = 'block';
            } else {
                totalContainer.style.display = 'none';
            }
        }

        if (durasiInput) {
            durasiInput.addEventListener('input', updateTotalHarga);
        }

        // Validasi form sebelum submit
        function validateForm() {
            const durasi = document.getElementById('durasi_jam').value;
            if (!durasi || durasi < 1) {
                alert('Silakan masukkan durasi sewa yang valid!');
                return false;
            }
            if (durasi > 24) {
                alert('Durasi sewa maksimal 24 jam!');
                return false;
            }
            return confirm('Konfirmasi peminjaman?\nDurasi: ' + durasi + ' jam\nTotal: ' + totalHargaSpan.innerHTML);
        }
    </script>
</body>

</html>

<style>
    /* === DETAIL PAGE STYLES === */
    .detail-container {
        padding: 3rem 0;
        min-height: calc(100vh - 200px);
    }

    /* Breadcrumb */
    .breadcrumb-custom {
        margin-bottom: 1.5rem;
    }

    .breadcrumb-custom .breadcrumb {
        background: transparent;
        padding: 0;
    }

    .breadcrumb-custom .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
        transition: all 0.3s;
    }

    .breadcrumb-custom .breadcrumb-item a:hover {
        color: #764ba2;
    }

    .breadcrumb-custom .breadcrumb-item.active {
        color: #ffffff !important;
    }

    .breadcrumb-custom .breadcrumb-item::before {
        color: #8b93b8;
    }

    /* Detail Card */
    .detail-card {
        background: #11162e;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .detail-card:hover {
        box-shadow: 0 25px 50px rgba(102, 126, 234, 0.15);
    }

    /* Detail Image */
    .detail-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        min-height: 400px;
    }

    .detail-image:hover {
        transform: scale(1.02);
    }

    /* Detail Info */
    .detail-info {
        padding: 2rem;
    }

    .detail-title {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff !important;
        margin-bottom: 1rem;
    }

    .detail-title i {
        color: #667eea;
    }

    .detail-description {
        color: #ffffff !important;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        font-size: 1rem;
    }

    /* Price Card */
    .price-card {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 1rem 1.5rem;
        border-radius: 16px;
        display: inline-block;
        margin-bottom: 1.5rem;
    }

    .price-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        display: block;
        margin-bottom: 0.25rem;
    }

    .price-value {
        color: #ffffff !important;
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1;
    }

    .price-perhour {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        margin-left: 0.25rem;
    }

    /* Status Card */
    .status-card {
        background: rgba(10, 14, 39, 0.5);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(102, 126, 234, 0.15);
    }

    .status-label {
        color: #8b93b8;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
        display: block;
    }

    .status-value {
        color: #00b894 !important;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .status-value i {
        margin-right: 0.5rem;
    }

    /* Button Rent */
    .btn-rent {
        background: linear-gradient(135deg, #00b894, #00cec9);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #ffffff !important;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 184, 148, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-rent:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 184, 148, 0.4);
        color: #ffffff !important;
    }

    /* Button Login Required */
    .btn-login-required {
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #ffffff !important;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-login-required:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        color: #ffffff !important;
        text-decoration: none;
    }

    /* Modal Styles */
    .modal-content-custom {
        background: #11162e;
        border: 1px solid rgba(102, 126, 234, 0.3);
        border-radius: 20px;
        overflow: hidden;
    }

    .modal-header-custom {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .modal-header-custom h5 {
        color: #ffffff !important;
        font-weight: 700;
    }

    .modal-header-custom .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body-custom {
        padding: 1.5rem;
        background: #11162e;
    }

    .modal-footer-custom {
        background: #0d1228;
        border-top: 1px solid rgba(102, 126, 234, 0.2);
        padding: 1rem 1.5rem;
    }

    /* Form Labels */
    .form-label-white {
        color: #ffffff !important;
        margin-bottom: 0.5rem;
        display: block;
        font-weight: 500;
    }

    .form-label-white i {
        color: #667eea;
        margin-right: 0.5rem;
    }

    /* Form Controls */
    .form-control-custom {
        background: rgba(10, 14, 39, 0.8);
        border: 1px solid rgba(102, 126, 234, 0.3);
        border-radius: 12px;
        color: #ffffff !important;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        background: rgba(10, 14, 39, 1);
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        color: #ffffff !important;
        outline: none;
    }

    .form-control-custom::placeholder {
        color: rgba(160, 168, 208, 0.5);
    }

    .form-control-custom[readonly] {
        background: rgba(10, 14, 39, 0.5);
        cursor: not-allowed;
    }

    /* Total Price Card */
    .total-price-card {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        display: inline-block;
        width: 100%;
    }

    .total-price-card .price-value {
        font-size: 1.3rem;
    }

    /* Help Text */
    .help-text {
        color: #8b93b8 !important;
        font-size: 0.75rem;
        margin-top: 0.5rem;
        display: block;
    }

    .help-text i {
        margin-right: 0.25rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .detail-container {
            padding: 1.5rem 0;
        }

        .detail-info {
            padding: 1.5rem;
        }

        .detail-title {
            font-size: 1.5rem;
            margin-top: 0.5rem;
        }

        .price-value {
            font-size: 1.3rem;
        }

        .btn-rent,
        .btn-login-required {
            width: 100%;
            justify-content: center;
        }

        .detail-image {
            min-height: 250px;
        }

        .modal-body-custom {
            padding: 1.25rem;
        }
    }
</style>