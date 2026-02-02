<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);
$provinsi_id = (int)($_GET['provinsi_id'] ?? 0);

// Mode 1: Tampil detail wisata individual (dengan id)
if ($id) {
    // Get wisata details
    $q = mysqli_query($koneksi, "
        SELECT w.*, p.nama AS provinsi_nama, k.nama AS kota_nama, m.file_path, m.file_name
        FROM wisata w
        LEFT JOIN provinsi p ON p.id = w.provinsi_id
        LEFT JOIN kota k ON k.id = w.kota_id
        LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
        WHERE w.id = $id
        LIMIT 1
    ");

    if (!$q || mysqli_num_rows($q) === 0) {
        header('Location: index.php');
        exit;
    }

    $wisata = mysqli_fetch_assoc($q);
    $is_detail_mode = true;
    
    // Get wisata lain di kota yang sama
    $wisata_related = [];
    $q = mysqli_query($koneksi, "
        SELECT w.*, m.file_path, m.file_name
        FROM wisata w
        LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
        WHERE w.kota_id = " . (int)$wisata['kota_id'] . " AND w.id != $id AND w.status = 'aktif'
        ORDER BY w.id DESC
        LIMIT 6
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $wisata_related[] = $r;
    }
}
// Mode 2: Tampil list wisata dari provinsi (dengan provinsi_id)
elseif ($provinsi_id) {
    // Get provinsi info
    $q = mysqli_query($koneksi, "SELECT * FROM provinsi WHERE id = $provinsi_id LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $provinsi = mysqli_fetch_assoc($q);
    }
    
    // Get wisata list
    $wisata_list = [];
    $q = mysqli_query($koneksi, "
        SELECT w.*, m.file_path, m.file_name
        FROM wisata w
        LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
        WHERE w.provinsi_id = $provinsi_id AND w.status = 'aktif'
        ORDER BY w.id DESC
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $wisata_list[] = $r;
    }
    
    $is_detail_mode = false;
} else {
    header('Location: index.php');
    exit;
}

$wisata = $is_detail_mode ? $wisata : null;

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
    <title><?= $is_detail_mode ? htmlspecialchars($wisata['nama']) : (isset($provinsi) ? htmlspecialchars($provinsi['nama']) . ' - ' : '') ?>Wisata | <?= SITE_NAME ?></title>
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
            <a href="detail-provinsi.php?id=<?= $wisata['provinsi_id'] ?>"><?= htmlspecialchars($wisata['provinsi_nama']) ?></a> / 
            <?php if (!empty($wisata['kota_id'])): ?>
            <a href="detail-kota.php?id=<?= $wisata['kota_id'] ?>"><?= htmlspecialchars($wisata['kota_nama']) ?></a> / 
            <?php endif; ?>
            <span><?= htmlspecialchars($wisata['nama']) ?></span>
            <?php else: ?>
            <a href="detail-provinsi.php?id=<?= $provinsi['id'] ?>"><?= htmlspecialchars($provinsi['nama']) ?></a> / 
            <span>Wisata</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title">
            <i class="fas fa-landmark"></i>
            <?php if ($is_detail_mode): ?>
            <?= htmlspecialchars($wisata['nama']) ?>
            <?php else: ?>
            <?= htmlspecialchars($provinsi['nama']) ?> - Daftar Wisata
            <?php endif; ?>
        </h1>
        <?php if ($is_detail_mode): ?>
        <p class="page-subtitle"><?= htmlspecialchars($wisata['kota_nama'] ?? $wisata['provinsi_nama']) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_detail_mode): ?>
    <!-- DETAIL MODE -->
    
    <!-- Info Box -->
    <div class="info-box">
        <p><strong><i class="fas fa-map-pin"></i> Lokasi:</strong> <?= htmlspecialchars($wisata['kota_nama'] ?? $wisata['provinsi_nama']) ?></p>
        <?php if (!empty($wisata['jam_buka'])): ?>
        <p><strong><i class="fas fa-clock"></i> Jam Operasional:</strong> <?= htmlspecialchars($wisata['jam_buka']) ?></p>
        <?php endif; ?>
        <?php if (!empty($wisata['harga_tiket'])): ?>
        <p><strong><i class="fas fa-ticket-alt"></i> Harga Tiket:</strong> IDR <?= number_format($wisata['harga_tiket'], 0, ',', '.') ?></p>
        <?php endif; ?>
    </div>

    <!-- Deskripsi -->
    <?php if (!empty($wisata['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($wisata['nama']) ?></h3>
        <p><?= nl2br(htmlspecialchars($wisata['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Wisata Lain di Kota yang Sama -->
    <?php if (!empty($wisata_related)): ?>
    <div class="section">
        <h2 class="section-title">
            <i class="fas fa-compass"></i> Wisata Lain di <?= htmlspecialchars($wisata['kota_nama']) ?>
        </h2>
        <div class="items-grid">
            <?php foreach ($wisata_related as $w): ?>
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
    
    <?php else: ?>
    <!-- LIST MODE -->
    
    <?php if (!empty($wisata_list)): ?>
    <div class="items-grid">
        <?php foreach ($wisata_list as $w): ?>
        <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="card">
            <img src="<?= getMediaFoto($w['file_path'], $w['file_name']) ?>" alt="<?= htmlspecialchars($w['nama']) ?>" class="card-image">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($w['nama']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars(substr($w['deskripsi'] ?? '', 0, 80)) ?><?= strlen($w['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                <div class="card-footer">
                    <span class="card-type"><i class="fas fa-landmark"></i> Wisata</span>
                    <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
        <i class="fas fa-landmark" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <p style="color: #9ca3af; font-size: 15px;">Tidak ada wisata yang tersedia</p>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>

