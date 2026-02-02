<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);
$provinsi_id = (int)($_GET['provinsi_id'] ?? 0);

// Mode 1: Tampil detail kuliner individual (dengan id)
if ($id) {
    // Get kuliner details
    $q = mysqli_query($koneksi, "
        SELECT k.*, pr.nama AS provinsi_nama, c.nama AS kota_nama, m.file_path, m.file_name
        FROM kuliner k
        LEFT JOIN provinsi pr ON pr.id = k.provinsi_id
        LEFT JOIN kota c ON c.id = k.kota_id
        LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = k.id AND m.is_cover = 1
        WHERE k.id = $id
        LIMIT 1
    ");

    if (!$q || mysqli_num_rows($q) === 0) {
        header('Location: index.php');
        exit;
    }

    $kuliner = mysqli_fetch_assoc($q);
    $is_detail_mode = true;
    
    // Get kuliner lain di kota yang sama
    $kuliner_related = [];
    $q = mysqli_query($koneksi, "
        SELECT k.*, m.file_path, m.file_name
        FROM kuliner k
        LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = k.id AND m.is_cover = 1
        WHERE k.kota_id = " . (int)$kuliner['kota_id'] . " AND k.id != $id AND k.status = 'aktif'
        ORDER BY k.id DESC
        LIMIT 6
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $kuliner_related[] = $r;
    }
}
// Mode 2: Tampil list kuliner dari provinsi (dengan provinsi_id)
elseif ($provinsi_id) {
    // Get provinsi info
    $q = mysqli_query($koneksi, "SELECT * FROM provinsi WHERE id = $provinsi_id LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $provinsi = mysqli_fetch_assoc($q);
    }
    
    // Get kuliner list
    $kuliner_list = [];
    $q = mysqli_query($koneksi, "
        SELECT k.*, m.file_path, m.file_name
        FROM kuliner k
        LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = k.id AND m.is_cover = 1
        WHERE k.provinsi_id = $provinsi_id AND k.status = 'aktif'
        ORDER BY k.nama_kuliner ASC
    ");
    while ($r = mysqli_fetch_assoc($q)) {
        $kuliner_list[] = $r;
    }
    
    $is_detail_mode = false;
} else {
    header('Location: index.php');
    exit;
}

$kuliner = $is_detail_mode ? $kuliner : null;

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
    <title><?= $is_detail_mode ? htmlspecialchars($kuliner['nama_kuliner']) : (isset($provinsi) ? htmlspecialchars($provinsi['nama']) . ' - ' : '') ?>Kuliner | <?= SITE_NAME ?></title>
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
            <a href="detail-provinsi.php?id=<?= $kuliner['provinsi_id'] ?>"><?= htmlspecialchars($kuliner['provinsi_nama']) ?></a> / 
            <?php if (!empty($kuliner['kota_id'])): ?>
            <a href="detail-kota.php?id=<?= $kuliner['kota_id'] ?>"><?= htmlspecialchars($kuliner['kota_nama']) ?></a> / 
            <?php endif; ?>
            <span><?= htmlspecialchars($kuliner['nama_kuliner']) ?></span>
            <?php else: ?>
            <a href="detail-provinsi.php?id=<?= $provinsi['id'] ?>"><?= htmlspecialchars($provinsi['nama']) ?></a> / 
            <span>Kuliner</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title">
            <i class="fas fa-utensils"></i>
            <?php if ($is_detail_mode): ?>
            <?= htmlspecialchars($kuliner['nama_kuliner']) ?>
            <?php else: ?>
            <?= htmlspecialchars($provinsi['nama']) ?> - Daftar Kuliner
            <?php endif; ?>
        </h1>
        <?php if ($is_detail_mode): ?>
        <p class="page-subtitle"><?= htmlspecialchars($kuliner['kota_nama'] ?? $kuliner['provinsi_nama']) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <?php if ($is_detail_mode): ?>
    <!-- DETAIL MODE -->
    
    <!-- Info Box -->
    <div class="info-box">
        <p><strong><i class="fas fa-map-pin"></i> Lokasi:</strong> <?= htmlspecialchars($kuliner['kota_nama'] ?? $kuliner['provinsi_nama']) ?></p>
        <?php if (!empty($kuliner['alamat'])): ?>
        <p><strong><i class="fas fa-address-card"></i> Alamat:</strong> <?= htmlspecialchars($kuliner['alamat']) ?></p>
        <?php endif; ?>
        <?php if (!empty($kuliner['harga_rata_rata'])): ?>
        <p><strong><i class="fas fa-money-bill"></i> Harga Rata-rata:</strong> IDR <?= number_format($kuliner['harga_rata_rata'], 0, ',', '.') ?></p>
        <?php endif; ?>
        <div class="rating-box">
            <span class="stars">★★★★★</span>
            <span style="color: #64748b;">4.7 (189 ulasan)</span>
        </div>
    </div>

    <!-- Deskripsi -->
    <?php if (!empty($kuliner['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($kuliner['nama_kuliner']) ?></h3>
        <p><?= nl2br(htmlspecialchars($kuliner['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Informasi Kuliner -->
    <div class="section">
        <h2 class="section-title"><i class="fas fa-utensils"></i> Informasi Kuliner</h2>
        <div class="info-grid">
            <div class="info-item">
                <i class="fas fa-leaf"></i>
                <h3>Bahan Lokal</h3>
                <p>Menggunakan bahan-bahan segar dari daerah setempat</p>
            </div>
            <div class="info-item">
                <i class="fas fa-fire"></i>
                <h3>Resep Tradisional</h3>
                <p>Resep turun-temurun yang telah teruji waktu</p>
            </div>
            <div class="info-item">
                <i class="fas fa-clock"></i>
                <h3>Jam Operasional</h3>
                <p>Buka setiap hari dari pukul 10:00 - 22:00</p>
            </div>
            <div class="info-item">
                <i class="fas fa-users"></i>
                <h3>Kapasitas</h3>
                <p>Dapat melayani hingga 100 pengunjung</p>
            </div>
            <div class="info-item">
                <i class="fas fa-credit-card"></i>
                <h3>Metode Pembayaran</h3>
                <p>Tunai, Kartu Kredit, dan E-wallet tersedia</p>
            </div>
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <h3>Reservasi</h3>
                <p>Hubungi kami untuk reservasi grup atau acara khusus</p>
            </div>
        </div>
    </div>

    <!-- Kuliner Lain di Kota yang Sama -->
    <?php if (!empty($kuliner_related)): ?>
    <div class="section">
        <h2 class="section-title"><i class="fas fa-utensils"></i> Kuliner Lain di <?= htmlspecialchars($kuliner['kota_nama']) ?></h2>
        <div class="items-grid">
            <?php foreach ($kuliner_related as $k): ?>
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
    
    <?php if (!empty($kuliner_list)): ?>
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
    <?php else: ?>
    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px; border: 1px solid #e5e7eb;">
        <i class="fas fa-utensils" style="font-size: 48px; color: #d1d5db; margin-bottom: 16px; display: block;"></i>
        <p style="color: #9ca3af; font-size: 15px;">Tidak ada kuliner yang tersedia</p>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>
