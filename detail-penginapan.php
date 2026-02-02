<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);
$provinsi_id = (int)($_GET['provinsi_id'] ?? 0);

// Mode 1: Tampil detail penginapan individual (dengan id)
if ($id) {
    // Get penginapan details
    $q = mysqli_query($koneksi, "
        SELECT p.*, pr.nama AS provinsi_nama, k.nama AS kota_nama, m.file_path, m.file_name
        FROM penginapan p
        LEFT JOIN provinsi pr ON pr.id = p.provinsi_id
        LEFT JOIN kota k ON k.id = p.kota_id
        LEFT JOIN media m ON m.ref_table = 'penginapan' AND m.ref_id = p.id AND m.is_cover = 1
        WHERE p.id = $id
        LIMIT 1
    ");

    if (!$q || mysqli_num_rows($q) === 0) {
        header('Location: index.php');
        exit;
    }

    $penginapan = mysqli_fetch_assoc($q);
    $is_detail_mode = true;
}
// Mode 2: Tampil list penginapan dari provinsi (dengan provinsi_id)
elseif ($provinsi_id) {
    // Get provinsi info
    $q = mysqli_query($koneksi, "SELECT * FROM provinsi WHERE id = $provinsi_id LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $provinsi = mysqli_fetch_assoc($q);
    }
    
    // Get penginapan list
    $penginapan_list = [];
    $q = mysqli_query($koneksi, "
        SELECT p.*, m.file_path, m.file_name
        FROM penginapan p
        LEFT JOIN media m ON m.ref_table = 'penginapan' AND m.ref_id = p.id AND m.is_cover = 1
        WHERE p.provinsi_id = $provinsi_id AND p.status = 'aktif'
        ORDER BY p.nama_penginapan ASC
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $penginapan_list[] = $r;
    }
    
    $is_detail_mode = false;
} else {
    header('Location: index.php');
    exit;
}

$penginapan = $is_detail_mode ? $penginapan : null;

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
    
    return 'https://via.placeholder.com/800x400?text=Foto+Tidak+Tersedia';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_detail_mode ? htmlspecialchars($penginapan['nama_penginapan']) : (isset($provinsi) ? htmlspecialchars($provinsi['nama']) . ' - ' : '') ?>Penginapan | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="view/styles/css/detail-pages.css">
</head>
<body>

<?php include 'view/styles/partials/header.php'; ?>

<!-- Header Section -->
<div class="page-header">
    <div class="header-content">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Home</a> / 
            <?php if ($is_detail_mode): ?>
            <a href="detail-provinsi.php?id=<?= $penginapan['provinsi_id'] ?>"><?= htmlspecialchars($penginapan['provinsi_nama']) ?></a> / 
            <?php if (!empty($penginapan['kota_id'])): ?>
            <a href="detail-kota.php?id=<?= $penginapan['kota_id'] ?>"><?= htmlspecialchars($penginapan['kota_nama']) ?></a> / 
            <?php endif; ?>
            <span><?= htmlspecialchars($penginapan['nama_penginapan']) ?></span>
            <?php else: ?>
            <a href="detail-provinsi.php?id=<?= $provinsi['id'] ?>"><?= htmlspecialchars($provinsi['nama']) ?></a> / 
            <span>Penginapan</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title">
            <i class="fas fa-hotel"></i>
            <?php if ($is_detail_mode): ?>
            <?= htmlspecialchars($penginapan['nama_penginapan']) ?>
            <?php else: ?>
            <?= htmlspecialchars($provinsi['nama']) ?> - Daftar Penginapan
            <?php endif; ?>
        </h1>
        <?php if ($is_detail_mode): ?>
        <p class="page-subtitle"><?= htmlspecialchars($penginapan['kota_nama'] ?? $penginapan['provinsi_nama']) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_detail_mode): ?>
    <!-- DETAIL MODE -->
    
    <!-- Info Box -->
    <div class="info-box">
        <p><strong><i class="fas fa-map-pin"></i> Lokasi:</strong> <?= htmlspecialchars($penginapan['kota_nama'] ?? $penginapan['provinsi_nama']) ?></p>
        <?php if (!empty($penginapan['alamat'])): ?>
        <p><strong><i class="fas fa-address-card"></i> Alamat:</strong> <?= htmlspecialchars($penginapan['alamat']) ?></p>
        <?php endif; ?>
        <?php if (!empty($penginapan['harga_per_malam'])): ?>
        <p><strong><i class="fas fa-money-bill"></i> Harga:</strong> IDR <?= number_format($penginapan['harga_per_malam'], 0, ',', '.') ?> / malam</p>
        <?php endif; ?>
        <div class="rating-box">
            <span class="stars">★★★★★</span>
            <span style="color: #64748b;">4.8 (245 ulasan)</span>
        </div>
    </div>

    <!-- Deskripsi -->
    <?php if (!empty($penginapan['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($penginapan['nama_penginapan']) ?></h3>
        <p><?= nl2br(htmlspecialchars($penginapan['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Fasilitas -->
    <div class="section">
        <h2 class="section-title"><i class="fas fa-star"></i> Fasilitas & Layanan</h2>
        <div class="info-grid">
            <div class="info-item">
                <i class="fas fa-wifi"></i>
                <h3>WiFi Gratis</h3>
                <p>Koneksi internet cepat di seluruh area penginapan</p>
            </div>
            <div class="info-item">
                <i class="fas fa-utensils"></i>
                <h3>Restoran & Kafe</h3>
                <p>Layanan makanan dan minuman tersedia 24 jam</p>
            </div>
            <div class="info-item">
                <i class="fas fa-swimming-pool"></i>
                <h3>Kolam Renang</h3>
                <p>Kolam renang outdoor dengan pemandangan indah</p>
            </div>
            <div class="info-item">
                <i class="fas fa-dumbbell"></i>
                <h3>Gym & Fitness</h3>
                <p>Fasilitas olahraga lengkap untuk tamu</p>
            </div>
            <div class="info-item">
                <i class="fas fa-spa"></i>
                <h3>Spa & Wellness</h3>
                <p>Layanan spa dan pijat profesional tersedia</p>
            </div>
            <div class="info-item">
                <i class="fas fa-concierge-bell"></i>
                <h3>Layanan Concierge</h3>
                <p>Tim profesional siap membantu kebutuhan Anda</p>
            </div>
        </div>
    </div>
    
    <?php else: ?>
    <!-- LIST MODE -->
    
    <?php if (!empty($penginapan_list)): ?>
    <div class="items-grid">
        <?php foreach ($penginapan_list as $p): ?>
        <a href="detail-penginapan.php?id=<?= $p['id'] ?>" class="card">
            <img src="<?= getMediaFoto($p['file_path'], $p['file_name']) ?>" alt="<?= htmlspecialchars($p['nama_penginapan']) ?>" class="card-image">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($p['nama_penginapan']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars(substr($p['deskripsi'] ?? '', 0, 80)) ?><?= strlen($p['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                <div class="card-footer">
                    <span class="card-type"><i class="fas fa-bed"></i> Hotel</span>
                    <a href="detail-penginapan.php?id=<?= $p['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
        <i class="fas fa-hotel" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <p style="color: #9ca3af; font-size: 15px;">Tidak ada penginapan yang tersedia</p>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>
