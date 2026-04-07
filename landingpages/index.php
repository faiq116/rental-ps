<?php
include "../backend/app.php";

$ps = mysqli_query($connect, "SELECT * FROM barang LIMIT 6");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental PS EON - Premium Gaming Experience</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Panggil CSS dari folder landingpages -->
    <link rel="stylesheet" href="css/style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">
                <i class="fas fa-gamepad me-3"></i>Rental PS EON
            </h1>
            <p class="lead mt-3">
                Tempat terbaik untuk bermain PlayStation dengan pengalaman premium
            </p>
            <div class="mt-4">
                <a href="daftar_ps.php" class="btn btn-custom-primary btn-lg">
                    <i class="fas fa-play me-2"></i>Lihat PlayStation
                </a>
            </div>
        </div>
    </section>

    <!-- LIST PS SECTION -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title text-white">
                    <i class="fas fa-tv me-2" style="color: #667eea;"></i>PlayStation Tersedia
                </h2>
                <p class="text-white-50">Pilih unit favoritmu dan rasakan sensasi bermain yang luar biasa</p>
            </div>

            <div class="row g-4">
                <?php
                $counter = 0;
                while ($row = mysqli_fetch_assoc($ps)) {
                    $counter++;
                    $badgeText = $counter <= 2 ? "POPULER" : "TERSEDIA";
                ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card card-ps position-relative">
                            <span class="badge-premium">
                                <i class="fas fa-star me-1"></i><?php echo $badgeText; ?>
                            </span>
                            <img src="../storage/barang/<?php echo htmlspecialchars($row['foto']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama_barang']); ?>">
                            <div class="card-body">
                                <h5><i class="fas fa-gamepad me-2" style="color: #667eea;"></i><?php echo htmlspecialchars($row['nama_barang']); ?></h5>
                                <p>
                                    <i class="fas fa-clock"></i> Rp <?php echo number_format($row['harga_per_jam']); ?> <span style="font-size: 0.9rem; color: #8b93b8;">/ jam</span>
                                </p>
                                <a href="detail_ps.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-primary-custom">
                                    <i class="fas fa-info-circle me-2"></i>Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <!-- Tombol Lihat Semua -->
            <div class="text-center mt-5">
                <a href="daftar_ps.php" class="btn btn-outline-light btn-lg px-5 py-3" style="border-radius: 50px; border-color: #667eea; color: #667eea;">
                    <i class="fas fa-arrow-right me-2"></i>Lihat Semua PlayStation
                </a>
            </div>
        </div>
    </section>

    <?php include "partials/footer.php"; ?>

</body>

</html>