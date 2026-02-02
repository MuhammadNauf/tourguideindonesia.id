<?php
require_once 'config/connection.php';
require_once 'config/config.php';

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    header('Location: index.php');
    exit;
}

$keyword = mysqli_real_escape_string($koneksi, $q);

// Helper function untuk foto
function getMediaFoto($file_path = null, $file_name = null) {
    if (!empty($file_path)) {
        $full_path = __DIR__ . '/' . $file_path;
        if (file_exists($full_path)) {
            return $file_path;
        }
    }
    
    if (!empty($file_name)) {
        $full_path = __DIR__ . '/uploads/foto/' . $file_name;
        if (file_exists($full_path)) {
            return 'uploads/foto/' . $file_name;
        }
    }
    
    return 'https://via.placeholder.com/300x200?text=Foto+Tidak+Tersedia';
}

// Hitung total hasil
$total_results = 0;

// PROVINSI
$provinsi_list = [];
$q_provinsi = mysqli_query($koneksi,"
    SELECT p.id, p.nama, m.file_path, m.file_name
    FROM provinsi p
    LEFT JOIN media m ON m.ref_table = 'provinsi' AND m.ref_id = p.id AND m.is_cover = 1
    WHERE p.nama LIKE '%$keyword%'
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_provinsi)) {
    $provinsi_list[] = $r;
    $total_results++;
}

// KOTA
$kota_list = [];
$q_kota = mysqli_query($koneksi,"
    SELECT k.id, k.nama, p.nama as provinsi_nama, m.file_path, m.file_name
    FROM kota k
    LEFT JOIN provinsi p ON p.id = k.provinsi_id
    LEFT JOIN media m ON m.ref_table = 'kota' AND m.ref_id = k.id AND m.is_cover = 1
    WHERE k.nama LIKE '%$keyword%'
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_kota)) {
    $kota_list[] = $r;
    $total_results++;
}

// WISATA
$wisata_list = [];
$q_wisata = mysqli_query($koneksi,"
    SELECT w.id, w.nama, w.deskripsi, p.nama as provinsi_nama, m.file_path, m.file_name
    FROM wisata w
    LEFT JOIN provinsi p ON p.id = w.provinsi_id
    LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
    WHERE w.status = 'aktif' AND (w.nama LIKE '%$keyword%' OR w.deskripsi LIKE '%$keyword%')
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_wisata)) {
    $wisata_list[] = $r;
    $total_results++;
}

// PENGINAPAN
$penginapan_list = [];
$q_penginapan = mysqli_query($koneksi,"
    SELECT p.id, p.nama_penginapan as nama, p.deskripsi, m.file_path, m.file_name
    FROM penginapan p
    LEFT JOIN media m ON m.ref_table = 'penginapan' AND m.ref_id = p.id AND m.is_cover = 1
    WHERE p.status = 'aktif' AND (p.nama_penginapan LIKE '%$keyword%' OR p.deskripsi LIKE '%$keyword%')
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_penginapan)) {
    $penginapan_list[] = $r;
    $total_results++;
}

// KULINER
$kuliner_list = [];
$q_kuliner = mysqli_query($koneksi,"
    SELECT k.id, k.nama_kuliner as nama, k.deskripsi, m.file_path, m.file_name
    FROM kuliner k
    LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = k.id AND m.is_cover = 1
    WHERE k.status = 'aktif' AND (k.nama_kuliner LIKE '%$keyword%' OR k.deskripsi LIKE '%$keyword%')
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_kuliner)) {
    $kuliner_list[] = $r;
    $total_results++;
}

// ARTIKEL
$artikel_list = [];
$q_artikel = mysqli_query($koneksi,"
    SELECT a.id, a.judul, a.konten, a.kategori, a.created_at, m.file_path, m.file_name
    FROM artikel a
    LEFT JOIN media m ON m.ref_table = 'artikel' AND m.ref_id = a.id AND m.is_cover = 1
    WHERE a.status = 'publish' AND (a.judul LIKE '%$keyword%' OR a.konten LIKE '%$keyword%')
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_artikel)) {
    $artikel_list[] = $r;
    $total_results++;
}

// BANDARA
$bandara_list = [];
$q_bandara = mysqli_query($koneksi,"
    SELECT b.id, b.nama_bandara as nama, b.deskripsi, m.file_path, m.file_name
    FROM bandara b
    LEFT JOIN media m ON m.ref_table = 'bandara' AND m.ref_id = b.id AND m.is_cover = 1
    WHERE b.status = 'aktif' AND (b.nama_bandara LIKE '%$keyword%' OR b.deskripsi LIKE '%$keyword%')
    LIMIT 6
");
while($r = mysqli_fetch_assoc($q_bandara)) {
    $bandara_list[] = $r;
    $total_results++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian: <?= htmlspecialchars($q) ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .search-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 60px 2rem;
        }

        .search-header {
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .search-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 10px;
        }

        .search-header p {
            color: #6b7280;
            font-size: 16px;
        }

        .search-results {
            display: grid;
            gap: 50px;
        }

        .result-section {
            display: grid;
            gap: 20px;
        }

        .result-section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .result-section-title i {
            color: #3b82f6;
            font-size: 24px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .result-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .result-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
            transform: translateY(-4px);
        }

        .result-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f3f4f6;
        }

        .result-card-body {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .result-card-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .result-card-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 12px;
            flex: 1;
        }

        .result-card-meta {
            font-size: 12px;
            color: #9ca3af;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .result-card-meta i {
            color: #3b82f6;
        }

        .empty-results {
            text-align: center;
            padding: 60px 20px;
            background: #f9fafb;
            border-radius: 12px;
        }

        .empty-results i {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-results h2 {
            color: #6b7280;
            margin-bottom: 10px;
        }

        .empty-results p {
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .search-container {
                padding: 40px 1.5rem;
            }

            .search-header h1 {
                font-size: 1.8rem;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'view/styles/partials/header.php'; ?>

<div class="search-container">
    <div class="search-header">
        <h1><i class="fas fa-search"></i> Hasil Pencarian</h1>
        <p>Mencari: <strong><?= htmlspecialchars($q) ?></strong> - Ditemukan <?= $total_results ?> hasil</p>
    </div>

    <?php if ($total_results === 0): ?>
        <div class="empty-results">
            <i class="fas fa-search"></i>
            <h2>Tidak ada hasil ditemukan</h2>
            <p>Coba gunakan kata kunci yang berbeda atau lebih spesifik</p>
            <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    <?php else: ?>
        <div class="search-results">
            <!-- PROVINSI -->
            <?php if (!empty($provinsi_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-map"></i> Provinsi (<?= count($provinsi_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($provinsi_list as $p): ?>
                    <a href="detail-provinsi.php?id=<?= $p['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($p['file_path'], $p['file_name']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($p['nama']) ?></h3>
                            <div class="result-card-meta">
                                <i class="fas fa-map-pin"></i> Provinsi
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- KOTA -->
            <?php if (!empty($kota_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-city"></i> Kota (<?= count($kota_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($kota_list as $k): ?>
                    <a href="detail-kota.php?id=<?= $k['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($k['file_path'], $k['file_name']) ?>" alt="<?= htmlspecialchars($k['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($k['nama']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars($k['provinsi_nama']) ?></p>
                            <div class="result-card-meta">
                                <i class="fas fa-map-pin"></i> Kota
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- WISATA -->
            <?php if (!empty($wisata_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-landmark"></i> Wisata (<?= count($wisata_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($wisata_list as $w): ?>
                    <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($w['file_path'], $w['file_name']) ?>" alt="<?= htmlspecialchars($w['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($w['nama']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars(substr($w['deskripsi'], 0, 80)) ?>...</p>
                            <div class="result-card-meta">
                                <i class="fas fa-map-pin"></i> <?= htmlspecialchars($w['provinsi_nama']) ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- PENGINAPAN -->
            <?php if (!empty($penginapan_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-hotel"></i> Penginapan (<?= count($penginapan_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($penginapan_list as $p): ?>
                    <a href="detail-penginapan.php?id=<?= $p['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($p['file_path'], $p['file_name']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($p['nama']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars(substr($p['deskripsi'], 0, 80)) ?>...</p>
                            <div class="result-card-meta">
                                <i class="fas fa-bed"></i> Penginapan
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- KULINER -->
            <?php if (!empty($kuliner_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-utensils"></i> Kuliner (<?= count($kuliner_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($kuliner_list as $k): ?>
                    <a href="detail-kuliner.php?id=<?= $k['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($k['file_path'], $k['file_name']) ?>" alt="<?= htmlspecialchars($k['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($k['nama']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars(substr($k['deskripsi'], 0, 80)) ?>...</p>
                            <div class="result-card-meta">
                                <i class="fas fa-utensils"></i> Kuliner
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- BANDARA -->
            <?php if (!empty($bandara_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-plane"></i> Bandara (<?= count($bandara_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($bandara_list as $b): ?>
                    <a href="detail-bandara.php?id=<?= $b['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($b['file_path'], $b['file_name']) ?>" alt="<?= htmlspecialchars($b['nama']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($b['nama']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars(substr($b['deskripsi'], 0, 80)) ?>...</p>
                            <div class="result-card-meta">
                                <i class="fas fa-plane"></i> Bandara
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- ARTIKEL -->
            <?php if (!empty($artikel_list)): ?>
            <div class="result-section">
                <h2 class="result-section-title">
                    <i class="fas fa-newspaper"></i> Artikel (<?= count($artikel_list) ?>)
                </h2>
                <div class="result-grid">
                    <?php foreach ($artikel_list as $a): ?>
                    <a href="detail-artikel.php?id=<?= $a['id'] ?>" class="result-card">
                        <img src="<?= getMediaFoto($a['file_path'], $a['file_name']) ?>" alt="<?= htmlspecialchars($a['judul']) ?>" class="result-card-image">
                        <div class="result-card-body">
                            <h3 class="result-card-title"><?= htmlspecialchars($a['judul']) ?></h3>
                            <p class="result-card-desc"><?= htmlspecialchars(substr(strip_tags($a['konten']), 0, 80)) ?>...</p>
                            <div class="result-card-meta">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($a['kategori']) ?>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>




