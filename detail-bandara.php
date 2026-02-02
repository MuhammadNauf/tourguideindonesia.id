<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);
$provinsi_id = (int)($_GET['provinsi_id'] ?? 0);

// Mode 1: Tampil detail bandara individual (dengan id)
if ($id) {
    // Get bandara details
    $q = mysqli_query($koneksi, "
        SELECT b.*, p.nama AS provinsi_nama, m.file_path, m.file_name
        FROM bandara b
        LEFT JOIN provinsi p ON p.id = b.provinsi_id
        LEFT JOIN media m ON m.ref_table = 'bandara' AND m.ref_id = b.id AND m.is_cover = 1
        WHERE b.id = $id
        LIMIT 1
    ");

    if (!$q || mysqli_num_rows($q) === 0) {
        header('Location: index.php');
        exit;
    }

    $bandara = mysqli_fetch_assoc($q);
    $is_detail_mode = true;
}
// Mode 2: Tampil list bandara dari provinsi (dengan provinsi_id)
elseif ($provinsi_id) {
    // Get provinsi info
    $q = mysqli_query($koneksi, "SELECT * FROM provinsi WHERE id = $provinsi_id LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $provinsi = mysqli_fetch_assoc($q);
    }
    
    // Get bandara list
    $bandara_list = [];
    $q = mysqli_query($koneksi, "
        SELECT b.*, m.file_path, m.file_name
        FROM bandara b
        LEFT JOIN media m ON m.ref_table = 'bandara' AND m.ref_id = b.id AND m.is_cover = 1
        WHERE b.provinsi_id = $provinsi_id
        ORDER BY b.nama_bandara ASC
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $bandara_list[] = $r;
    }
    
    $is_detail_mode = false;
} else {
    header('Location: index.php');
    exit;
}

$bandara = $is_detail_mode ? $bandara : null;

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
    <title><?= $is_detail_mode ? htmlspecialchars($bandara['nama_bandara']) : (isset($provinsi) ? htmlspecialchars($provinsi['nama']) . ' - ' : '') ?>Bandara | <?= SITE_NAME ?></title>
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
            <a href="detail-provinsi.php?id=<?= $bandara['provinsi_id'] ?>"><?= htmlspecialchars($bandara['provinsi_nama']) ?></a> / 
            <span><?= htmlspecialchars($bandara['nama_bandara']) ?></span>
            <?php else: ?>
            <a href="detail-provinsi.php?id=<?= $provinsi['id'] ?>"><?= htmlspecialchars($provinsi['nama']) ?></a> / 
            <span>Bandara</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title">
            <i class="fas fa-plane"></i>
            <?php if ($is_detail_mode): ?>
            <?= htmlspecialchars($bandara['nama_bandara']) ?>
            <?php else: ?>
            <?= htmlspecialchars($provinsi['nama']) ?> - Daftar Bandara
            <?php endif; ?>
        </h1>
        <?php if ($is_detail_mode): ?>
        <p class="page-subtitle"><?= htmlspecialchars($bandara['provinsi_nama']) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_detail_mode): ?>
    <!-- DETAIL MODE -->
    
    <!-- Info Box -->
    <div class="info-box">
        <p><strong><i class="fas fa-map-pin"></i> Lokasi:</strong> <?= htmlspecialchars($bandara['provinsi_nama']) ?></p>
        <?php if (!empty($bandara['kode_bandara'])): ?>
        <p><strong><i class="fas fa-code"></i> Kode Bandara:</strong> <?= htmlspecialchars($bandara['kode_bandara']) ?></p>
        <?php endif; ?>
        <?php if (!empty($bandara['alamat'])): ?>
        <p><strong><i class="fas fa-address-card"></i> Alamat:</strong> <?= htmlspecialchars($bandara['alamat']) ?></p>
        <?php endif; ?>
    </div>

    <!-- Deskripsi -->
    <?php if (!empty($bandara['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($bandara['nama_bandara']) ?></h3>
        <p><?= nl2br(htmlspecialchars($bandara['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Informasi Bandara -->
    <div class="section">
        <h2 class="section-title"><i class="fas fa-info-circle"></i> Informasi Bandara</h2>
        <div class="info-grid">
            <div class="info-item">
                <i class="fas fa-plane"></i>
                <h3>Fasilitas Penerbangan</h3>
                <p>Bandara internasional dengan berbagai maskapai penerbangan</p>
            </div>
            <div class="info-item">
                <i class="fas fa-taxi"></i>
                <h3>Transportasi</h3>
                <p>Tersedia layanan taksi, rental mobil, dan transportasi umum</p>
            </div>
            <div class="info-item">
                <i class="fas fa-utensils"></i>
                <h3>Fasilitas Makanan</h3>
                <p>Berbagai pilihan restoran dan kafe di terminal</p>
            </div>
            <div class="info-item">
                <i class="fas fa-wifi"></i>
                <h3>Konektivitas</h3>
                <p>WiFi gratis tersedia di seluruh area terminal</p>
            </div>
            <div class="info-item">
                <i class="fas fa-bed"></i>
                <h3>Akomodasi Terdekat</h3>
                <p>Hotel dan penginapan tersedia di sekitar bandara</p>
            </div>
            <div class="info-item">
                <i class="fas fa-info"></i>
                <h3>Informasi Lebih Lanjut</h3>
                <p>Hubungi bandara untuk informasi detail dan layanan khusus</p>
            </div>
        </div>
    </div>
    
    <?php else: ?>
    <!-- LIST MODE -->
    
    <?php if (!empty($bandara_list)): ?>
    <div class="items-grid">
        <?php foreach ($bandara_list as $b): ?>
        <a href="detail-bandara.php?id=<?= $b['id'] ?>" class="card">
            <img src="<?= getMediaFoto($b['file_path'], $b['file_name']) ?>" alt="<?= htmlspecialchars($b['nama_bandara']) ?>" class="card-image">
            <div class="card-body">
                <h3 class="card-title"><?= htmlspecialchars($b['nama_bandara']) ?></h3>
                <p class="card-desc"><?= htmlspecialchars(substr($b['deskripsi'] ?? '', 0, 80)) ?><?= strlen($b['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                <div class="card-footer">
                    <span class="card-type"><i class="fas fa-plane"></i> Bandara</span>
                    <a href="detail-bandara.php?id=<?= $b['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
        <i class="fas fa-plane" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <p style="color: #9ca3af; font-size: 15px;">Tidak ada bandara yang tersedia</p>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>
