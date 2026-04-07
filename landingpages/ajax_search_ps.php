<?php
include "../backend/app.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// Query dasar
$query = "SELECT * FROM barang";

// Tambahkan filter search
if (!empty($search)) {
    $query .= " WHERE nama_barang LIKE '%$search%'";
}

// Tambahkan sorting
switch ($sort) {
    case 'termurah':
        $query .= " ORDER BY harga_per_jam ASC";
        break;
    case 'termahal':
        $query .= " ORDER BY harga_per_jam DESC";
        break;
    case 'terbaru':
    default:
        $query .= " ORDER BY id_barang DESC";
        break;
}

$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <div class="daftar-card">
            <img src="../storage/barang/<?php echo htmlspecialchars($row['foto']); ?>"
                class="daftar-card-img w-100"
                alt="<?php echo htmlspecialchars($row['nama_barang']); ?>">
            <div class="daftar-card-body">
                <h5 class="daftar-card-title">
                    <i class="fas fa-gamepad"></i>
                    <?php echo htmlspecialchars($row['nama_barang']); ?>
                </h5>
                <p class="daftar-card-price">
                    <i class="fas fa-clock"></i>
                    Rp <?php echo number_format($row['harga_per_jam']); ?>
                    <span style="font-size: 0.9rem; color: #8b93b8;">/ jam</span>
                </p>
                <a href="detail_ps.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-detail">
                    <i class="fas fa-info-circle"></i>Detail
                </a>
            </div>
        </div>
    <?php
    }
} else {
    ?>
    <div class="empty-state">
        <i class="fas fa-search"></i>
        <h4>Tidak Ditemukan</h4>
        <p>Maaf, PlayStation yang Anda cari tidak tersedia.</p>
    </div>
<?php
}
?>