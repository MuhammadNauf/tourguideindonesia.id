<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);
$provinsi_id = (int)($_GET['provinsi_id'] ?? 0);

// Mode 1: Tampil detail kota individual (dengan id)
if ($id) {
    // Get kota details
    $q = mysqli_query($koneksi, "
        SELECT k.*, p.nama AS provinsi_nama, m.file_path, m.file_name
        FROM kota k
        LEFT JOIN provinsi p ON p.id = k.provinsi_id
        LEFT JOIN media m ON m.ref_table = 'kota' AND m.ref_id = k.id AND m.is_cover = 1
        WHERE k.id = $id
        LIMIT 1
    ");

    if (!$q || mysqli_num_rows($q) === 0) {
        header('Location: index.php');
        exit;
    }

    $kota = mysqli_fetch_assoc($q);
    $is_detail_mode = true;
}
// Mode 2: Tampil list kota dari provinsi (dengan provinsi_id)
elseif ($provinsi_id) {
    // Get provinsi info
    $q = mysqli_query($koneksi, "SELECT * FROM provinsi WHERE id = $provinsi_id LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $provinsi = mysqli_fetch_assoc($q);
    }
    
    // Get kota list
    $kota_list = [];
    $q = mysqli_query($koneksi, "
        SELECT k.*, m.file_path, m.file_name
        FROM kota k
        LEFT JOIN media m ON m.ref_table = 'kota' AND m.ref_id = k.id AND m.is_cover = 1
        WHERE k.provinsi_id = $provinsi_id
        ORDER BY k.nama ASC
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $kota_list[] = $r;
    }
    
    $is_detail_mode = false;
} else {
    header('Location: index.php');
    exit;
}

$kota = $is_detail_mode ? $kota : null;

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

// Get wisata di kota ini
$wisata_list = [];
if ($is_detail_mode) {
    $q = mysqli_query($koneksi, "
        SELECT w.*, m.file_path, m.file_name
        FROM wisata w
        LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
        WHERE w.kota_id = $id AND w.status = 'aktif'
        ORDER BY w.id DESC
        LIMIT 6
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $wisata_list[] = $r;
    }
}

// Get penginapan di kota ini
$penginapan_list = [];
if ($is_detail_mode) {
    $q = mysqli_query($koneksi, "
        SELECT DISTINCT pen.*, m.file_path, m.file_name
        FROM penginapan pen
        LEFT JOIN media m ON m.ref_table = 'penginapan' AND m.ref_id = pen.id AND m.is_cover = 1
        LEFT JOIN wisata w ON w.kota_id = $id
        WHERE pen.status = 'aktif'
        LIMIT 6
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $penginapan_list[] = $r;
    }
}

// Get kuliner di kota ini
$kuliner_list = [];
if ($is_detail_mode) {
    $q = mysqli_query($koneksi, "
        SELECT DISTINCT kul.*, m.file_path, m.file_name
        FROM kuliner kul
        LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = kul.id AND m.is_cover = 1
        LEFT JOIN wisata w ON w.kota_id = $id
        WHERE kul.status = 'aktif'
        LIMIT 6
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $kuliner_list[] = $r;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_detail_mode ? htmlspecialchars($kota['nama']) : (isset($provinsi) ? htmlspecialchars($provinsi['nama']) . ' - ' : '') ?>Kota | <?= SITE_NAME ?></title>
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
            <a href="detail-provinsi.php?id=<?= $kota['provinsi_id'] ?>"><?= htmlspecialchars($kota['provinsi_nama']) ?></a> / 
            <span><?= htmlspecialchars($kota['nama']) ?></span>
            <?php else: ?>
            <a href="detail-provinsi.php?id=<?= $provinsi['id'] ?>"><?= htmlspecialchars($provinsi['nama']) ?></a> / 
            <span>Kota</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title">
            <i class="fas fa-city"></i>
            <?php if ($is_detail_mode): ?>
            <?= htmlspecialchars($kota['nama']) ?>
            <?php else: ?>
            <?= htmlspecialchars($provinsi['nama']) ?> - Daftar Kota
            <?php endif; ?>
        </h1>
        <?php if ($is_detail_mode): ?>
        <p class="page-subtitle"><?= htmlspecialchars($kota['provinsi_nama']) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_detail_mode): ?>
    <!-- DETAIL MODE -->
    
    <!-- Deskripsi -->
    <?php if (!empty($kota['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($kota['nama']) ?></h3>
        <p><?= nl2br(htmlspecialchars($kota['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Wisata -->
    <?php if (!empty($wisata_list)): ?>
    <div class="section">
        <h2 class="section-title">
            <i class="fas fa-landmark"></i> Destinasi Wisata
        </h2>
        <div class="items-grid">
            <?php foreach ($wisata_list as $w): ?>
            <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="card">
                <img src="<?= getMediaFoto($w['file_path'], $w['file_name']) ?>" alt="<?= htmlspecialchars($w['nama']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($w['nama']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($w['deskripsi'] ?? '', 0, 80)) ?><?= strlen($w['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-star"></i> Wisata</span>
                        <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Penginapan -->
    <?php if (!empty($penginapan_list)): ?>
    <div class="section">
        <h2 class="section-title">
            <i class="fas fa-hotel"></i> Penginapan
        </h2>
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
    </div>
    <?php endif; ?>

    <!-- Kuliner -->
    <?php if (!empty($kuliner_list)): ?>
    <div class="section">
        <h2 class="section-title">
            <i class="fas fa-utensils"></i> Kuliner Lokal
        </h2>
        <div class="items-grid">
            <?php foreach ($kuliner_list as $k): ?>
            <a href="detail-kuliner.php?id=<?= $k['id'] ?>" class="card">
                <img src="<?= getMediaFoto($k['file_path'], $k['file_name']) ?>" alt="<?= htmlspecialchars($k['nama_kuliner']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($k['nama_kuliner']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($k['deskripsi'] ?? '', 0, 80)) ?><?= strlen($k['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-utensils"></i> Kuliner</span>
                        <a href="detail-kuliner.php?id=<?= $k['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- LIST MODE -->
    
    <?php if (!empty($kota_list)): ?>
    <div class="items-grid">
        <?php foreach ($kota_list as $k): ?>
        <a href="detail-kota.php?id=<?= $k['id'] ?>" class="card">
            <img src="<?= getMediaFoto($k['file_path'], $k['file_name']) ?>" alt="<?= htmlspecialchars($k['nama']) ?>" class="card-image">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($k['nama']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars(substr($k['deskripsi'] ?? '', 0, 80)) ?><?= strlen($k['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                <div class="card-footer">
                    <span class="card-type"><i class="fas fa-map-pin"></i> Kota</span>
                    <a href="detail-kota.php?id=<?= $k['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
        <i class="fas fa-city" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <p style="color: #9ca3af; font-size: 15px;">Tidak ada kota yang tersedia</p>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>

