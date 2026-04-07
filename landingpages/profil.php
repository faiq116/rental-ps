<?php
session_start();
include "../backend/app.php";

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: auth/login.php?error=login_dulu");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil data user - perbaikan: tabel 'users' bukan 'user'
$user_query = mysqli_query($connect, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($user_query);

// Jika user tidak ditemukan
if (!$user) {
    header("Location: auth/login.php?error=user_not_found");
    exit();
}

// Ambil history peminjaman
$history_query = mysqli_query($connect, "
    SELECT p.*, b.nama_barang, b.harga_per_jam, b.foto 
    FROM peminjaman p 
    JOIN barang b ON p.id_barang = b.id_barang 
    WHERE p.id_user = '$id_user' 
    ORDER BY p.tanggal_pinjam DESC
");

// Hitung statistik
$total_sewa = mysqli_num_rows($history_query);
$total_biaya = 0;
$status_counts = ['selesai' => 0, 'proses' => 0, 'batal' => 0];

// Reset pointer query untuk hitung ulang
if ($total_sewa > 0) {
    mysqli_data_seek($history_query, 0);
    while ($row = mysqli_fetch_assoc($history_query)) {
        $total_biaya += $row['total_harga'];
        if ($row['status'] == 'selesai') $status_counts['selesai']++;
        elseif ($row['status'] == 'proses') $status_counts['proses']++;
        elseif ($row['status'] == 'batal') $status_counts['batal']++;
    }
    // Reset pointer lagi untuk tampilkan data
    mysqli_data_seek($history_query, 0);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Rental PS EON</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <div class="profile-container">
        <div class="container">

            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user['nama']); ?></h1>
                <p class="profile-username">@<?php echo htmlspecialchars($user['username']); ?></p>
            </div>

            <div class="row">
                <!-- Kolom Kiri - Info Profil -->
                <div class="col-lg-4">
                    <!-- Info Akun -->
                    <div class="profile-info-card">
                        <h3 class="info-title">
                            <i class="fas fa-user"></i> Informasi Akun
                        </h3>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-user me-2"></i>Nama Lengkap</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['nama']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-at me-2"></i>Username</div>
                            <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-envelope me-2"></i>Email</div>
                            <div class="info-value"><?php echo isset($user['email']) ? htmlspecialchars($user['email']) : '-'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-calendar-alt me-2"></i>Bergabung Sejak</div>
                            <div class="info-value">
                                <?php
                                if (isset($user['created_at']) && !empty($user['created_at'])) {
                                    $tanggal = new DateTime($user['created_at']);
                                    echo $tanggal->format('d F Y');
                                } else {
                                    echo '-';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik -->
                    <div class="profile-info-card">
                        <h3 class="info-title">
                            <i class="fas fa-chart-line"></i> Statistik
                        </h3>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-gamepad me-2"></i>Total Sewa</div>
                            <div class="info-value"><?php echo $total_sewa; ?> kali</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-money-bill-wave me-2"></i>Total Belanja</div>
                            <div class="info-value">Rp <?php echo number_format($total_biaya); ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-check-circle me-2"></i>Selesai</div>
                            <div class="info-value"><?php echo $status_counts['selesai']; ?> sewa</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-spinner me-2"></i>Proses</div>
                            <div class="info-value"><?php echo $status_counts['proses']; ?> sewa</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label"><i class="fas fa-times-circle me-2"></i>Batal</div>
                            <div class="info-value"><?php echo $status_counts['batal']; ?> sewa</div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan - History Peminjaman -->
                <div class="col-lg-8">
                    <div class="history-card">
                        <h3 class="info-title">
                            <i class="fas fa-history"></i> History Peminjaman
                        </h3>

                        <?php if ($total_sewa > 0): ?>
                            <div class="table-responsive">
                                <table class="history-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>PlayStation</th>
                                            <th>Durasi</th>
                                            <th>Total Harga</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($history = mysqli_fetch_assoc($history_query)): ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    if (isset($history['tanggal_pinjam'])) {
                                                        $tgl = new DateTime($history['tanggal_pinjam']);
                                                        echo $tgl->format('d/m/Y H:i');
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($history['nama_barang']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">Rp <?php echo number_format($history['harga_per_jam']); ?>/jam</small>
                                                </td>
                                                <td><?php echo $history['durasi_jam']; ?> jam</td>
                                                <td>Rp <?php echo number_format($history['total_harga']); ?></td>
                                                <td>
                                                    <?php
                                                    $status_class = '';
                                                    $status_text = '';
                                                    if ($history['status'] == 'selesai') {
                                                        $status_class = 'selesai';
                                                        $status_text = 'Selesai';
                                                    } elseif ($history['status'] == 'proses') {
                                                        $status_class = 'proses';
                                                        $status_text = 'Diproses';
                                                    } else {
                                                        $status_class = 'batal';
                                                        $status_text = 'Dibatalkan';
                                                    }
                                                    ?>
                                                    <span class="status-badge <?php echo $status_class; ?>">
                                                        <?php echo $status_text; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="detail_ps.php?id=<?php echo $history['id_barang']; ?>"
                                                        class="btn btn-sm btn-detail" style="padding: 5px 12px; font-size: 0.75rem;">
                                                        <i class="fas fa-eye"></i> Lihat
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-history">
                                <i class="fas fa-ticket-alt"></i>
                                <h5>Belum Ada Riwayat Peminjaman</h5>
                                <p>Anda belum pernah menyewa PlayStation. Yuk sewa sekarang!</p>
                                <a href="daftar_ps.php" class="btn btn-rent mt-3" style="display: inline-block;">
                                    <i class="fas fa-gamepad me-2"></i>Sewa Sekarang
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "partials/footer.php"; ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<style>
    /* === PROFILE PAGE STYLES === */
    .profile-container {
        padding: 3rem 0;
        min-height: calc(100vh - 200px);
    }

    /* Profile Header */
    .profile-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        text-align: center;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .profile-avatar i {
        font-size: 3rem;
        color: white;
    }

    .profile-name {
        color: white;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .profile-username {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
    }

    /* Profile Info Card */
    .profile-info-card {
        background: #11162e;
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 20px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-title {
        color: white;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid rgba(102, 126, 234, 0.2);
    }

    .info-title i {
        color: #667eea;
        margin-right: 0.5rem;
    }

    .info-row {
        display: flex;
        margin-bottom: 1rem;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    }

    .info-label {
        width: 120px;
        color: #8b93b8;
        font-weight: 500;
    }

    .info-value {
        color: white;
        flex: 1;
    }

    /* History Table */
    .history-card {
        background: #11162e;
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 20px;
        padding: 1.5rem;
    }

    .history-table {
        width: 100%;
        color: white;
    }

    .history-table th {
        color: #667eea;
        font-weight: 600;
        padding: 1rem 0.75rem;
        border-bottom: 1px solid rgba(102, 126, 234, 0.2);
    }

    .history-table td {
        padding: 1rem 0.75rem;
        color: #a0a8d0;
        border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    }

    .history-table tr:hover td {
        background: rgba(102, 126, 234, 0.05);
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge.selesai {
        background: rgba(0, 184, 148, 0.2);
        color: #00b894;
    }

    .status-badge.proses {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    .status-badge.batal {
        background: rgba(255, 107, 107, 0.2);
        color: #ff6b6b;
    }

    /* Empty History */
    .empty-history {
        text-align: center;
        padding: 3rem;
    }

    .empty-history i {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .empty-history h5 {
        color: white;
        margin-bottom: 0.5rem;
    }

    .empty-history p {
        color: #8b93b8;
    }

    /* Edit Profile Button */
    .btn-edit-profile {
        background: rgba(102, 126, 234, 0.2);
        border: 1px solid rgba(102, 126, 234, 0.5);
        color: #667eea;
        padding: 8px 20px;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .btn-edit-profile:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-color: transparent;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            padding: 1.5rem 0;
        }

        .info-row {
            flex-direction: column;
        }

        .info-label {
            width: 100%;
            margin-bottom: 0.25rem;
        }

        .history-table {
            font-size: 0.85rem;
        }

        .history-table th,
        .history-table td {
            padding: 0.75rem 0.5rem;
        }

        .status-badge {
            font-size: 0.7rem;
            padding: 2px 8px;
        }
    }
</style>