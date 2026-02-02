<?php
include 'config/connection.php';
include 'config/config.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: index.php');
    exit;
}

// Get provinsi details
$q = mysqli_query($koneksi, "
    SELECT p.*, m.file_path, m.file_name
    FROM provinsi p
    LEFT JOIN media m ON m.ref_table = 'provinsi' AND m.ref_id = p.id AND m.is_cover = 1
    WHERE p.id = $id
    LIMIT 1
");

if (!$q || mysqli_num_rows($q) === 0) {
    header('Location: index.php');
    exit;
}

$provinsi = mysqli_fetch_assoc($q);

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

// Get wisata di provinsi ini
$wisata_list = [];
$q = mysqli_query($koneksi, "
    SELECT w.*, m.file_path, m.file_name
    FROM wisata w
    LEFT JOIN media m ON m.ref_table = 'wisata' AND m.ref_id = w.id AND m.is_cover = 1
    WHERE w.provinsi_id = $id AND w.status = 'aktif'
    ORDER BY w.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $wisata_list[] = $r;
}

// Get penginapan di provinsi ini (melalui wisata)
$penginapan_list = [];
$q = mysqli_query($koneksi, "
    SELECT DISTINCT pen.*, m.file_path, m.file_name
    FROM penginapan pen
    LEFT JOIN media m ON m.ref_table = 'penginapan' AND m.ref_id = pen.id AND m.is_cover = 1
    LEFT JOIN wisata w ON w.provinsi_id = $id
    WHERE pen.status = 'aktif'
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $penginapan_list[] = $r;
}

// Get kuliner di provinsi ini (melalui wisata)
$kuliner_list = [];
$q = mysqli_query($koneksi, "
    SELECT DISTINCT kul.*, m.file_path, m.file_name
    FROM kuliner kul
    LEFT JOIN media m ON m.ref_table = 'kuliner' AND m.ref_id = kul.id AND m.is_cover = 1
    LEFT JOIN wisata w ON w.provinsi_id = $id
    WHERE kul.status = 'aktif'
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $kuliner_list[] = $r;
}

// Get bandara di provinsi ini
$bandara_list = [];
$q = mysqli_query($koneksi, "
    SELECT b.*, m.file_path, m.file_name
    FROM bandara b
    LEFT JOIN media m ON m.ref_table = 'bandara' AND m.ref_id = b.id AND m.is_cover = 1
    WHERE b.provinsi_id = $id AND b.status = 'aktif'
    ORDER BY b.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $bandara_list[] = $r;
}

// Get kota di provinsi ini
$kota_list = [];
$q = mysqli_query($koneksi, "
    SELECT kt.*, m.file_path, m.file_name
    FROM kota kt
    LEFT JOIN media m ON m.ref_table = 'kota' AND m.ref_id = kt.id AND m.is_cover = 1
    WHERE kt.provinsi_id = $id
    ORDER BY kt.nama ASC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $kota_list[] = $r;
}

// Get pelabuhan di provinsi ini
$pelabuhan_list = [];
$q = mysqli_query($koneksi, "
    SELECT p.*, m.file_path, m.file_name
    FROM pelabuhan p
    LEFT JOIN media m ON m.ref_table = 'pelabuhan' AND m.ref_id = p.id AND m.is_cover = 1
    WHERE p.id_provinsi = $id
    ORDER BY p.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $pelabuhan_list[] = $r;
}

// Get menu kuliner di provinsi ini
$menu_kuliner_list = [];
$q = mysqli_query($koneksi, "
    SELECT mk.*, m.file_path, m.file_name
    FROM menu_kuliner mk
    LEFT JOIN media m ON m.ref_table = 'menu_kuliner' AND m.ref_id = mk.id AND m.is_cover = 1
    ORDER BY mk.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $menu_kuliner_list[] = $r;
}

// Get perbelanjaan di provinsi ini
$perbelanjaan_list = [];
$q = mysqli_query($koneksi, "
    SELECT pb.*, m.file_path, m.file_name
    FROM perbelanjaan pb
    LEFT JOIN media m ON m.ref_table = 'perbelanjaan' AND m.ref_id = pb.id AND m.is_cover = 1
    ORDER BY pb.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $perbelanjaan_list[] = $r;
}

// Get bioskop di provinsi ini
$bioskop_list = [];
$q = mysqli_query($koneksi, "
    SELECT b.*, m.file_path, m.file_name
    FROM bioskop b
    LEFT JOIN media m ON m.ref_table = 'bioskop' AND m.ref_id = b.id AND m.is_cover = 1
    ORDER BY b.id DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $bioskop_list[] = $r;
}

// Get artikel terkait provinsi ini
$artikel_list = [];
$q = mysqli_query($koneksi, "
    SELECT a.*, m.file_path, m.file_name
    FROM artikel a
    LEFT JOIN media m ON m.ref_table = 'artikel' AND m.ref_id = a.id AND m.is_cover = 1
    WHERE a.status = 'publish' AND (a.konten LIKE '%".mysqli_real_escape_string($koneksi, $provinsi['nama'])."%' OR a.kategori LIKE '%".mysqli_real_escape_string($koneksi, $provinsi['nama'])."%')
    ORDER BY a.created_at DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($q)) {
    $artikel_list[] = $r;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($provinsi['nama']) ?> | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="view/styles/css/detail-provinsi.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'view/styles/partials/header.php'; ?>

<!-- Header Section -->
<div class="page-header">
    <div class="header-content">
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Home</a> / 
            <span><?= htmlspecialchars($provinsi['nama']) ?></span>
        </div>
        <h1 class="page-title">
            <i class="fas fa-map"></i>
            <?= htmlspecialchars($provinsi['nama']) ?>
        </h1>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Quick Navigation Menu -->
    <?php include 'view/styles/partials/menu-list.php'; ?>

    <!-- Deskripsi -->
    <?php if (!empty($provinsi['deskripsi'])): ?>
    <div class="description-box">
        <h3>Tentang <?= htmlspecialchars($provinsi['nama']) ?></h3>
        <p><?= nl2br(htmlspecialchars($provinsi['deskripsi'])) ?></p>
    </div>
    <?php endif; ?>

    <!-- Kota -->
    <?php if (!empty($kota_list)): ?>
    <div class="section" id="kota-section">
        <h2 class="section-title">
            <i class="fas fa-city"></i> Kota/Kabupaten
        </h2>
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
    </div>
    <?php endif; ?>

    <!-- Bandara -->
    <?php if (!empty($bandara_list)): ?>
    <div class="section" id="bandara-section">
        <h2 class="section-title">
            <i class="fas fa-plane"></i> Bandara
        </h2>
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
    </div>
    <?php endif; ?>

    <!-- Wisata -->
    <?php if (!empty($wisata_list)): ?>
    <div class="section" id="wisata-section">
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
    <div class="section" id="penginapan-section">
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
    <div class="section" id="kuliner-section">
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

    <!-- Pelabuhan -->
    <?php if (!empty($pelabuhan_list)): ?>
    <div class="section" id="pelabuhan-section">
        <h2 class="section-title">
            <i class="fas fa-ship"></i> Pelabuhan
        </h2>
        <div class="items-grid">
            <?php foreach ($pelabuhan_list as $p): ?>
            <a href="detail-pelabuhan.php?id=<?= $p['id'] ?>" class="card">
                <img src="<?= getMediaFoto($p['file_path'], $p['file_name']) ?>" alt="<?= htmlspecialchars($p['nama_pelabuhan']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($p['nama_pelabuhan']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($p['deskripsi'] ?? '', 0, 80)) ?><?= strlen($p['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-ship"></i> Pelabuhan</span>
                        <a href="detail-pelabuhan.php?id=<?= $p['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Menu Kuliner -->
    <?php if (!empty($menu_kuliner_list)): ?>
    <div class="section" id="menu-kuliner-section">
        <h2 class="section-title">
            <i class="fas fa-bowl-food"></i> Menu Kuliner
        </h2>
        <div class="items-grid">
            <?php foreach ($menu_kuliner_list as $mk): ?>
            <a href="detail-menu-kuliner.php?id=<?= $mk['id'] ?>" class="card">
                <img src="<?= getMediaFoto($mk['file_path'], $mk['file_name']) ?>" alt="<?= htmlspecialchars($mk['nama_menu']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($mk['nama_menu']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($mk['deskripsi'] ?? '', 0, 80)) ?><?= strlen($mk['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-bowl-food"></i> Menu</span>
                        <a href="detail-menu-kuliner.php?id=<?= $mk['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Perbelanjaan -->
    <?php if (!empty($perbelanjaan_list)): ?>
    <div class="section" id="perbelanjaan-section">
        <h2 class="section-title">
            <i class="fas fa-shopping-bag"></i> Perbelanjaan
        </h2>
        <div class="items-grid">
            <?php foreach ($perbelanjaan_list as $pb): ?>
            <a href="detail-perbelanjaan.php?id=<?= $pb['id'] ?>" class="card">
                <img src="<?= getMediaFoto($pb['file_path'], $pb['file_name']) ?>" alt="<?= htmlspecialchars($pb['nama_perbelanjaan']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($pb['nama_perbelanjaan']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($pb['deskripsi'] ?? '', 0, 80)) ?><?= strlen($pb['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-shopping-bag"></i> Belanja</span>
                        <a href="detail-perbelanjaan.php?id=<?= $pb['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bioskop -->
    <?php if (!empty($bioskop_list)): ?>
    <div class="section" id="bioskop-section">
        <h2 class="section-title">
            <i class="fas fa-film"></i> Bioskop
        </h2>
        <div class="items-grid">
            <?php foreach ($bioskop_list as $b): ?>
            <a href="detail-bioskop.php?id=<?= $b['id'] ?>" class="card">
                <img src="<?= getMediaFoto($b['file_path'], $b['file_name']) ?>" alt="<?= htmlspecialchars($b['nama_bioskop']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($b['nama_bioskop']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr($b['deskripsi'] ?? '', 0, 80)) ?><?= strlen($b['deskripsi'] ?? '') > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-film"></i> Bioskop</span>
                        <a href="detail-bioskop.php?id=<?= $b['id'] ?>" class="card-link">Lihat <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Artikel Terkait -->
    <?php if (!empty($artikel_list)): ?>
    <div class="section" id="artikel-section">
        <h2 class="section-title">
            <i class="fas fa-newspaper"></i> Artikel Terkait
        </h2>
        <div class="items-grid">
            <?php foreach ($artikel_list as $a): ?>
            <a href="detail-artikel.php?id=<?= $a['id'] ?>" class="card">
                <img src="<?= getMediaFoto($a['file_path'], $a['file_name']) ?>" alt="<?= htmlspecialchars($a['judul']) ?>" class="card-image">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($a['judul']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars(substr(strip_tags($a['konten']), 0, 80)) ?><?= strlen(strip_tags($a['konten'])) > 80 ? '...' : '' ?></p>
                    <div class="card-footer">
                        <span class="card-type"><i class="fas fa-tag"></i> <?= htmlspecialchars($a['kategori']) ?></span>
                        <a href="detail-artikel.php?id=<?= $a['id'] ?>" class="card-link">Baca <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

</body>
</html>
