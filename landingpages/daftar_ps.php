<?php
include "../backend/app.php";

// Pagination (opsional)
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$total_query = mysqli_query($connect, "SELECT COUNT(*) as total FROM barang");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data dengan limit
$data = mysqli_query($connect, "SELECT * FROM barang LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar PlayStation - Rental PS EON</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "partials/navbar.php"; ?>

    <div class="daftar-container">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-gamepad me-2"></i>Daftar PlayStation
                </h1>
                <p class="page-subtitle">
                    Pilih unit PlayStation favoritmu dan rasakan pengalaman bermain terbaik
                </p>
            </div>

            <!-- Search & Filter Bar -->
            <div class="filter-bar">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <input type="text" id="searchInput" class="form-control search-input"
                            placeholder="Cari PlayStation...">
                    </div>
                    <div class="col-md-4">
                        <select id="sortSelect" class="form-select search-input">
                            <option value="terbaru">Terbaru</option>
                            <option value="termurah">Termurah</option>
                            <option value="termahal">Termahal</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Card Grid -->
            <div class="card-grid" id="cardGrid">
                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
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
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-gamepad"></i>
                        <h4>Belum Ada PlayStation</h4>
                        <p>Maaf, saat ini belum ada PlayStation yang tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination-custom">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <?php include "partials/footer.php"; ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Search & Filter Script -->
    <script>
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const cardGrid = document.getElementById('cardGrid');

        // Fungsi untuk memuat ulang data
        function loadData() {
            const search = searchInput.value;
            const sort = sortSelect.value;

            // Panggil file ajax_search_ps.php (sejajar dengan file ini)
            fetch(`ajax_search_ps.php?search=${encodeURIComponent(search)}&sort=${sort}`)
                .then(response => response.text())
                .then(data => {
                    if (cardGrid) {
                        cardGrid.innerHTML = data;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Debounce function untuk mengurangi request
        let debounceTimer;

        function debounceLoadData() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(loadData, 500);
        }

        // Event listener untuk search dan sort
        if (searchInput) {
            searchInput.addEventListener('keyup', debounceLoadData);
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', loadData);
        }
    </script>
</body>

</html>
<style>
    /* === DAFTAR PLAYSTATION PAGE STYLES === */
    .daftar-container {
        padding: 3rem 0;
        min-height: calc(100vh - 200px);
    }

    /* Page Header */
    .page-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #8b93b8;
        font-size: 1rem;
    }

    /* Search & Filter Bar */
    .filter-bar {
        background: #11162e;
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .search-input {
        background: rgba(10, 14, 39, 0.8);
        border: 1px solid rgba(102, 126, 234, 0.3);
        border-radius: 12px;
        color: white;
        padding: 10px 15px;
    }

    .search-input:focus {
        background: rgba(10, 14, 39, 1);
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        color: white;
    }

    .search-input::placeholder {
        color: rgba(160, 168, 208, 0.5);
    }

    .search-btn {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    /* Card Grid */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    /* Card PlayStation untuk halaman daftar */
    .daftar-card {
        background: #11162e;
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        height: 100%;
    }

    .daftar-card:hover {
        transform: translateY(-10px);
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
    }

    .daftar-card-img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .daftar-card:hover .daftar-card-img {
        transform: scale(1.05);
    }

    .daftar-card-body {
        padding: 1.5rem;
        background: #11162e;
    }

    .daftar-card-title {
        color: #ffffff !important;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .daftar-card-title i {
        color: #667eea;
        margin-right: 0.5rem;
    }

    .daftar-card-price {
        color: #a0a8d0;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.2rem;
    }

    .daftar-card-price i {
        color: #667eea;
        margin-right: 5px;
    }

    .btn-detail {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-detail:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, #764ba2, #667eea);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: #11162e;
        border-radius: 20px;
        border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .empty-state i {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        color: white;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #8b93b8;
    }

    /* Pagination */
    .pagination-custom {
        margin-top: 3rem;
        display: flex;
        justify-content: center;
    }

    .pagination-custom .page-link {
        background: #11162e;
        border: 1px solid rgba(102, 126, 234, 0.3);
        color: #a0a8d0;
        padding: 8px 16px;
        transition: all 0.3s;
    }

    .pagination-custom .page-link:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-color: transparent;
    }

    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-color: transparent;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .daftar-container {
            padding: 1.5rem 0;
        }

        .page-title {
            font-size: 1.8rem;
        }

        .card-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .daftar-card-img {
            height: 180px;
        }

        .filter-bar .row {
            flex-direction: column;
            gap: 0.5rem;
        }

        .search-btn {
            width: 100%;
        }
    }
</style>