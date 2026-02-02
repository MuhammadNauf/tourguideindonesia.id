<?php
include 'config/connection.php';
include 'config/config.php';

/* =========================
   HELPER FUNCTION FOTO
========================= */
function getMediaFoto($file_path = null, $file_name = null) {
    // Priority 1: gunakan file_path jika ada
    if (!empty($file_path)) {
        $full_path = __DIR__ . '/' . $file_path;
        if (file_exists($full_path)) {
            return $file_path;
        }
    }
    
    // Priority 2: coba uploads/foto/file_name
    if (!empty($file_name)) {
        $full_path = __DIR__ . '/uploads/foto/' . $file_name;
        if (file_exists($full_path)) {
            return 'uploads/foto/' . $file_name;
        }
    }
    
    // Default placeholder
    return 'https://via.placeholder.com/400x260?text=Foto+Tidak+Tersedia';
}

/* =========================
   HELPER FUNCTION VIDEO
========================= */
function getVideoPath() {
    // Coba berbagai lokasi video di assets
    $video_paths = [
        __DIR__ . '/view/styles/assets/pantai_laut_indonesia.mp4',
        __DIR__ . '/assets/pantai_laut_indonesia.mp4',
        __DIR__ . '/admin/assets/pantai_laut_indonesia.mp4',
    ];
    
    foreach ($video_paths as $path) {
        if (file_exists($path)) {
            // Return relative path dari root
            return str_replace(__DIR__ . '/', '', $path);
        }
    }
    
    // Return null jika video tidak ada
    return null;
}

/* ======================
   PROVINSI DI SUMATRA BARAT
====================== */
$provinsi_fokus = 4;

// Kota populer (top 6)
$kota_populer = [];
// Check if is_featured column exists
$check_featured = mysqli_query($koneksi, "SHOW COLUMNS FROM kota LIKE 'is_featured'");
$has_featured = mysqli_num_rows($check_featured) > 0;

if ($has_featured) {
    // Use featured kota if column exists
    $q = mysqli_query($koneksi,"
        SELECT 
            k.id,
            k.nama,
            p.nama AS provinsi_nama,
            m.file_path,
            m.file_name
        FROM kota k
        JOIN provinsi p ON p.id = k.provinsi_id
        LEFT JOIN media m 
            ON m.ref_table = 'kota'
            AND m.ref_id = k.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        WHERE k.is_featured = 1
        GROUP BY k.id
        ORDER BY k.nama ASC
        LIMIT 6
    ");
} else {
    // Fallback to old query if is_featured column doesn't exist
    $q = mysqli_query($koneksi,"
        SELECT 
            k.id,
            k.nama,
            p.nama AS provinsi_nama,
            m.file_path,
            m.file_name
        FROM kota k
        JOIN provinsi p ON p.id = k.provinsi_id
        LEFT JOIN media m 
            ON m.ref_table = 'kota'
            AND m.ref_id = k.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        WHERE k.provinsi_id = $provinsi_fokus
        GROUP BY k.id
        ORDER BY k.nama ASC
        LIMIT 3
    ");
}

if ($q) {
    while($r = mysqli_fetch_assoc($q)){
        $kota_populer[] = $r;
    }
}

/* ======================
   JUMLAH KOTA / PROVINSI
====================== */
$city_count = [];
$q = mysqli_query($koneksi,"
    SELECT provinsi_id, COUNT(*) total
    FROM kota
    GROUP BY provinsi_id
");
while($r = mysqli_fetch_assoc($q)){
    $city_count[$r['provinsi_id']] = $r['total'];
}

/* ======================
   PROVINSI REKOMENDASI (TOP 3)
====================== */
$provinsi_rekomendasi = [];

// Check if is_featured column exists in provinsi table
$check_featured = mysqli_query($koneksi, "SHOW COLUMNS FROM provinsi LIKE 'is_featured'");
$has_featured = mysqli_num_rows($check_featured) > 0;

if ($has_featured) {
    // Use featured provinsi if column exists
    $q = mysqli_query($koneksi,"
        SELECT 
            p.id,
            p.nama,
            m.file_name,
            m.file_path
        FROM provinsi p
        LEFT JOIN media m
            ON m.ref_table = 'provinsi'
            AND m.ref_id = p.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        WHERE p.is_featured = 1
        GROUP BY p.id
        ORDER BY p.id DESC
        LIMIT 3
    ");
} else {
    // Fallback to old query if is_featured column doesn't exist
    $q = mysqli_query($koneksi,"
        SELECT 
            p.id,
            p.nama,
            m.file_name,
            m.file_path
        FROM provinsi p
        LEFT JOIN media m
            ON m.ref_table = 'provinsi'
            AND m.ref_id = p.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        GROUP BY p.id
        ORDER BY p.id DESC
        LIMIT 3
    ");
}

while($r = mysqli_fetch_assoc($q)){
    $provinsi_rekomendasi[] = $r;
}


/* ======================
   WISATA (AMAN: JOIN PROVINSI)
====================== */
$wisata_by_provinsi = [];
$wisata_all = [];

$q = mysqli_query($koneksi,"
    SELECT 
        w.id,
        w.nama,
        w.deskripsi,
        w.provinsi_id,
        p.nama AS provinsi_nama,
        m.file_name,
        m.file_path
    FROM wisata w
    JOIN provinsi p ON p.id = w.provinsi_id
    LEFT JOIN media m 
        ON m.ref_table = 'wisata'
        AND m.ref_id = w.id
        AND m.tipe = 'foto'
        AND m.is_cover = 1
    WHERE w.status = 'aktif'
    GROUP BY w.id
    ORDER BY w.id DESC
");

if(!$q){
    die("Query Error: " . mysqli_error($koneksi));
}

while($r = mysqli_fetch_assoc($q)){
    $wisata_all[] = $r;
    $wisata_by_provinsi[$r['provinsi_id']][] = $r;
}

// WhatsApp number
$whatsapp_number = '6281234567890';

// Kota populer untuk booking form (top 6)
$kota_populer_booking = [];
$q = mysqli_query($koneksi,"
    SELECT 
        k.id,
        k.nama,
        p.nama AS provinsi_nama
    FROM kota k
    JOIN provinsi p ON p.id = k.provinsi_id
    ORDER BY k.id DESC
    LIMIT 6
");

while($r = mysqli_fetch_assoc($q)){
    $kota_populer_booking[] = $r;
}

// Top wisata (top 3)
$top_wisata = [];
// Check if is_featured column exists in wisata table
$check_wisata_featured = mysqli_query($koneksi, "SHOW COLUMNS FROM wisata LIKE 'is_featured'");
$has_wisata_featured = mysqli_num_rows($check_wisata_featured) > 0;

if ($has_wisata_featured) {
    // Use featured wisata if column exists
    $q = mysqli_query($koneksi,"
        SELECT 
            w.id,
            w.nama,
            w.deskripsi,
            w.provinsi_id,
            p.nama AS provinsi_nama,
            m.file_name,
            m.file_path
        FROM wisata w
        JOIN provinsi p ON p.id = w.provinsi_id
        LEFT JOIN media m 
            ON m.ref_table = 'wisata'
            AND m.ref_id = w.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        WHERE w.status = 'aktif' AND w.is_featured = 1
        GROUP BY w.id
        ORDER BY w.id DESC
        LIMIT 3
    ");
} else {
    // Fallback to old query if is_featured column doesn't exist
    $q = mysqli_query($koneksi,"
        SELECT 
            w.id,
            w.nama,
            w.deskripsi,
            w.provinsi_id,
            p.nama AS provinsi_nama,
            m.file_name,
            m.file_path
        FROM wisata w
        JOIN provinsi p ON p.id = w.provinsi_id
        LEFT JOIN media m 
            ON m.ref_table = 'wisata'
            AND m.ref_id = w.id
            AND m.tipe = 'foto'
            AND m.is_cover = 1
        WHERE w.status = 'aktif'
        GROUP BY w.id
        ORDER BY w.id DESC
        LIMIT 3
    ");
}

if ($q) {
    while($r = mysqli_fetch_assoc($q)){
        $top_wisata[] = $r;
    }
}

// Get video URL
$videoUrl = getVideoPath();

// Get artikel untuk blog section
$artikel_featured = null;
$artikel_list = [];

// Get featured artikel (terbaru, status publish) dengan media
$q_artikel = mysqli_query($koneksi, "
    SELECT 
        a.id,
        a.judul,
        a.konten,
        a.kategori,
        a.created_at,
        a.status,
        m.file_path,
        m.file_name
    FROM artikel a
    LEFT JOIN media m ON m.ref_table = 'artikel' AND m.ref_id = a.id AND m.is_cover = 1
    WHERE a.status = 'publish' 
    ORDER BY a.created_at DESC 
    LIMIT 1
");

if ($q_artikel && mysqli_num_rows($q_artikel) > 0) {
    $artikel_featured = mysqli_fetch_assoc($q_artikel);
}

// Get artikel list (3 artikel berikutnya, status publish) dengan media
$q_artikel_list = mysqli_query($koneksi, "
    SELECT 
        a.id,
        a.judul,
        a.konten,
        a.kategori,
        a.created_at,
        a.status,
        m.file_path,
        m.file_name
    FROM artikel a
    LEFT JOIN media m ON m.ref_table = 'artikel' AND m.ref_id = a.id AND m.is_cover = 1
    WHERE a.status = 'publish' 
    ORDER BY a.created_at DESC 
    LIMIT 1, 3
");

if ($q_artikel_list) {
    while ($row = mysqli_fetch_assoc($q_artikel_list)) {
        $artikel_list[] = $row;
    }
}

// Helper function untuk artikel foto
function getArtikelFoto($file_path = null, $file_name = null) {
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
    
    return 'https://via.placeholder.com/400x300?text=Artikel';
}

/* ======================
   PROVINSI FAVORIT (FORM SEARCH)
====================== */
$provinsi_favorit = [];

// Check if is_featured column exists in provinsi table
$check_featured = mysqli_query($koneksi, "SHOW COLUMNS FROM provinsi LIKE 'is_featured'");
$has_featured = mysqli_num_rows($check_featured) > 0;

if ($has_featured) {
    // Use featured provinsi if column exists
    $q = mysqli_query($koneksi, "
        SELECT id, nama
        FROM provinsi
        WHERE is_featured = 1
        ORDER BY id ASC
        LIMIT 5
    ");
    
    if ($q) {
        while ($r = mysqli_fetch_assoc($q)) {
            $provinsi_favorit[] = $r;
        }
    }
} else {
    // Fallback: ambil 5 provinsi pertama jika kolom tidak ada
    $q = mysqli_query($koneksi, "
        SELECT id, nama
        FROM provinsi
        ORDER BY id ASC
        LIMIT 5
    ");
    
    if ($q) {
        while ($r = mysqli_fetch_assoc($q)) {
            $provinsi_favorit[] = $r;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= SITE_NAME ?> | Explore Indonesia</title>
<link rel="stylesheet" href="view/styles/css/home.style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include 'view/styles/partials/header.php'; ?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-section">
<?php if(!empty($videoUrl)): ?>
<video autoplay muted loop playsinline class="hero-bg-video">
    <source src="<?= $videoUrl ?>" type="video/mp4">
</video>
<div class="hero-overlay"></div>
<?php else: ?>
<div class="hero-bg-video" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
<?php endif; ?>
<div class="hero-content">
    <div class="hero-badge">NIKMATI KETENANGAN & KEINDAH INDONESIA</div>
    <h1>Pesona Nusantara Indonesia</h1>
    <p>Jelajahi keindahan alam dan kekayaan budaya nusantara mulai dari sini.</p>
    
    <!-- ================= SEARCH BAR & PROVINCE FAVORITE ================= -->
    <form class="search-bar-wrapper" onsubmit="globalSearch(event)">

    <!-- PROVINSI FAVORIT -->
    <?php if(!empty($provinsi_favorit)): ?>
    <div class="search-favorite-provinsi">
        <h3>Destinasi Provinsi Pilihan</h3>
        <?php foreach($provinsi_favorit as $p): ?>
            <a href="detail-provinsi.php?id=<?= $p['id'] ?>" class="favorite-provinsi-btn">
                <span class="provinsi-name">
                    <?= htmlspecialchars($p['nama']) ?>
                </span>
                <span class="provinsi-star">★</span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- INPUT SEARCH -->
    <div class="search-input-group full">
        <i class="fas fa-search"></i>
        <input 
            type="text" 
            id="globalSearchQuery" 
            placeholder="Cari provinsi, kota, wisata, atau artikel..."
            required
        >
    </div>

    <button type="submit" class="search-btn">
        Cari <i class="fas fa-arrow-right"></i>
    </button>

</form>


</div>
</section>

<!-- ================= FEATURED WISATA ================= -->
<div class="container">
    <section>
        <div class="section-header">
            <div>
                <h2>Sorotan Wisata Utama</h2>
                <p class="section-subtitle">Temukan destinasi paling populer dan menaklukkan yang telah kami kurasi khusus untuk pengalaman liburan tak terlupakan Anda di Sumatra Barat dan sekitarnya.</p>
            </div>
            <a href="wisata.php" class="view-all-btn">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="featured-wisata-grid">
            <?php if(!empty($top_wisata)): ?>
                <?php foreach($top_wisata as $w): ?>
                <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="wisata-featured-card" style="text-decoration: none; color: inherit;">
                    <div class="image-wrapper">
                        <?php 
                            $foto_path = getMediaFoto($w['file_path'], $w['file_name']);
                        ?>
                        <img 
                            src="<?= $foto_path ?>" 
                            alt="<?= htmlspecialchars($w['nama']) ?>" 
                            onerror="this.src='https://via.placeholder.com/400x260?text=<?= urlencode($w['nama']) ?>'"
                            style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="new-badge">
                            <i class="fas fa-star"></i> New (120)
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="location">
                            <i class="fas fa-map-marker-alt"></i>
                            <?= htmlspecialchars($w['provinsi_nama']) ?>
                        </div>
                        <h3><?= htmlspecialchars($w['nama']) ?></h3>
                        <p><?= htmlspecialchars(substr($w['deskripsi'], 0, 100)) ?>...</p>
                        <div class="ticket-price">
                            <i class="fas fa-ticket-alt"></i>
                            Tiket Masuk: IDR 15.000
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">Tidak ada data wisata tersedia</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ================= FEATURED PROVINSI ================= -->
<section>
    <div class="section-header">
        <div>
            <h2>Jelajahi Provinsi</h2>
            <p class="section-subtitle">
                Temukan keindahan dan kekayaan budaya dari berbagai provinsi pilihan di Indonesia.
            </p>
        </div>
        <a href="provinsi.php" class="view-all-btn">
            Telusuri Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="featured-wisata-grid">
        <?php foreach($provinsi_rekomendasi as $p): ?>
        <a href="detail-provinsi.php?id=<?= $p['id'] ?>" 
           class="wisata-featured-card" 
           style="text-decoration:none;color:inherit;">

            <div class="image-wrapper">
                <?php $foto = getMediaFoto($p['file_path'], $p['file_name']); ?>
                <img src="<?= $foto ?>"
                     alt="<?= htmlspecialchars($p['nama']) ?>"
                     onerror="this.src='https://via.placeholder.com/400x260?text=<?= urlencode($p['nama']) ?>'">
            </div>

            <div class="card-content">
                <h3><?= htmlspecialchars($p['nama']) ?></h3>
                <p>
                    <?= $city_count[$p['id']] ?? 0 ?> Kota • Beragam destinasi wisata menarik
                </p>
                <div class="ticket-price">
                    <i class="fas fa-compass"></i> Telusuri Provinsi
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>


    <!-- ================= CITIES CAROUSEL ================= -->
    <section class="cities-section">
        <div class="section-header">
            <div>
                <h2>Jelajahi Kota Populer</h2>
                <p class="section-subtitle">Temukan keindahan tersembunyi dan destinasi wisata terbaik di berbagai kota pilihan. Mulai petualangan Anda dari sini.</p>
            </div>
            <a href="kota.php" class="view-all-btn">Lihat Semua Kota <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="cities-carousel">
            <?php if(!empty($kota_populer)): ?>
                <?php foreach($kota_populer as $k): ?>
                <div class="city-card">
                    <?php 
                        $foto_path = getMediaFoto($k['file_path'], $k['file_name']);
                    ?>
                    <img 
                        src="<?= $foto_path ?>" 
                        alt="<?= htmlspecialchars($k['nama']) ?>"
                        onerror="this.src='https://via.placeholder.com/400x320?text=<?= urlencode($k['nama']) ?>'"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    <div class="city-card-overlay">
                        <h3><?= htmlspecialchars($k['nama']) ?></h3>
                        <div class="location">
                            <i class="fas fa-map-pin"></i>
                            <?= htmlspecialchars($k['provinsi_nama']) ?>
                        </div>
                        <a href="detail-kota.php?id=<?= $k['id'] ?>" class="explore-link">Telusuri <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">Tidak ada data kota tersedia</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ================= BLOG SECTION ================= -->
    <section class="blog-section">
        <div class="section-header">
            <div>
                <h2>Jelajahi Kekayaan Budaya</h2>
                <p class="section-subtitle">Temukan cerita tersembunyi, sejarah mendalam, dan panduan wisata terbaik langsung dari Sumatra Barat dan seluruh Indonesia.</p>
            </div>
            <a href="artikel.php" class="view-all-btn">Lihat Semua Artikel <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="blog-content">
            <?php if ($artikel_featured): ?>
            <a href="detail-artikel.php?id=<?= $artikel_featured['id'] ?>" style="text-decoration: none; color: inherit; display: block;">
                <div class="blog-featured">
                    <img 
                        src="<?= getArtikelFoto($artikel_featured['file_path'], $artikel_featured['file_name']) ?>" 
                        alt="<?= htmlspecialchars($artikel_featured['judul']) ?>"
                        onerror="this.src='https://via.placeholder.com/600x420?text=<?= urlencode($artikel_featured['judul']) ?>'">
                    <div class="blog-featured-overlay">
                        <div class="blog-featured-badge"><?= htmlspecialchars($artikel_featured['kategori']) ?></div>
                        <h3><?= htmlspecialchars($artikel_featured['judul']) ?></h3>
                        <p><?= htmlspecialchars(substr(strip_tags($artikel_featured['konten']), 0, 100)) ?>...</p>
                    </div>
                </div>
            </a>
            <?php else: ?>
            <div class="blog-featured">
                <img src="https://via.placeholder.com/600x420?text=Blog+Featured" alt="Featured Blog">
                <div class="blog-featured-overlay">
                    <div class="blog-featured-badge">Kuliner Lokal</div>
                    <h3>Sejarah Rendang: Kuliner Terlezat Dunia</h3>
                    <p>Menelusuri asal-usul masakan rendang yang mendunia.</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="blog-list">
                <?php if (!empty($artikel_list)): ?>
                    <?php foreach ($artikel_list as $artikel): ?>
                    <a href="detail-artikel.php?id=<?= $artikel['id'] ?>" style="text-decoration: none; color: inherit;">
                        <div class="blog-item">
                            <img 
                                src="<?= getArtikelFoto($artikel['file_path'], $artikel['file_name']) ?>" 
                                alt="<?= htmlspecialchars($artikel['judul']) ?>"
                                onerror="this.src='https://via.placeholder.com/160x130?text=<?= urlencode(substr($artikel['judul'], 0, 20)) ?>'">
                            <div class="blog-item-content">
                                <div class="blog-item-badge"><?= htmlspecialchars(strtoupper($artikel['kategori'])) ?></div>
                                <h4><?= htmlspecialchars($artikel['judul']) ?></h4>
                                <div class="blog-item-date">
                                    <i class="fas fa-calendar"></i>
                                    <?= date('d/m/Y', strtotime($artikel['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback jika tidak ada artikel -->
                    <div class="blog-item">
                        <img src="https://via.placeholder.com/160x130?text=Blog1" alt="Blog">
                        <div class="blog-item-content">
                            <div class="blog-item-badge">PANDUAN WISATA</div>
                            <h4>7 Tempat Wajib Dikunjungi di Bukittinggi</h4>
                            <div class="blog-item-date">
                                <i class="fas fa-calendar"></i>
                                <?= date('d/m/Y') ?>
                            </div>
                        </div>
                    </div>

                    <div class="blog-item">
                        <img src="https://via.placeholder.com/160x130?text=Blog2" alt="Blog">
                        <div class="blog-item-content">
                            <div class="blog-item-badge">PANDUAN WISATA</div>
                            <h4>Tips Solo Traveling ke Sumatera Barat</h4>
                            <div class="blog-item-date">
                                <i class="fas fa-calendar"></i>
                                <?= date('d/m/Y') ?>
                            </div>
                        </div>
                    </div>

                    <div class="blog-item">
                        <img src="https://via.placeholder.com/160x130?text=Blog3" alt="Blog">
                        <div class="blog-item-content">
                            <div class="blog-item-badge">PANDUAN WISATA</div>
                            <h4>Mengenal Rumah Gadang</h4>
                            <div class="blog-item-date">
                                <i class="fas fa-calendar"></i>
                                <?= date('d/m/Y') ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php include 'view/styles/partials/footer.php'; ?>

<!-- ================= JS ================= -->
<script>
    // Configuration
    const WHATSAPP_NUMBER = '<?= $whatsapp_number ?>';

    // Switch booking tabs
    function switchBookingTab(tab) {
        document.querySelectorAll('.booking-content-wrapper').forEach(el => {
            el.classList.remove('active');
        });
        
        document.querySelectorAll('.booking-tab').forEach(el => {
            el.classList.remove('active');
        });
        
        document.getElementById(tab).classList.add('active');
        event.target.closest('.booking-tab').classList.add('active');
    }

    // Handle accommodation booking
    function handleAccommodationBooking(event) {
        event.preventDefault();
        const form = event.target;
        const city = form.querySelector('select').value || 'Padang';
        const message = `Halo, saya ingin memesan penginapan dengan detail:\n- Lokasi: ${city}\n\nMohon konfirmasi ketersediaan dan harga. Terima kasih!`;
        const whatsappUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank');
    }

    // Handle guide booking
    function handleGuideBooking(event) {
        event.preventDefault();
        const form = event.target;
        const name = form.querySelector('input[placeholder="Nama Anda"]').value;
        const phone = form.querySelector('input[placeholder="628xxx..."]').value;
        const email = form.querySelector('input[placeholder="email@example.com"]').value;
        const message = `Halo, saya ingin memesan guide tour dengan detail:\n\n👤 Nama: ${name}\n📞 WhatsApp: ${phone}\n📧 Email: ${email}\n\nMohon konfirmasi dan penawaran harga. Terima kasih!`;
        const whatsappUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank');
    }

    // Handle package booking
    function handlePackageBooking(event) {
        event.preventDefault();
        const form = event.target;
        const name = form.querySelector('input[placeholder="Nama Lengkap"]').value;
        const message = `Halo, saya tertarik dengan paket wisata Anda atas nama ${name}. Mohon berikan detail dan penawaran harga lengkap. Terima kasih!`;
        const whatsappUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank');
    }

    // Search wisata
    function searchWisata(event) {
        if (event) {
            event.preventDefault();
        }
        
        const query = document.getElementById('searchQuery')?.value || '';
        const location = document.getElementById('searchLocation')?.value || '';
        const category = document.getElementById('searchCategory')?.value || '';
        
        // Build search URL
        let searchUrl = 'search.php?';
        const params = [];
        
        if (query) params.push('q=' + encodeURIComponent(query));
        if (location) params.push('location=' + encodeURIComponent(location));
        if (category) params.push('category=' + encodeURIComponent(category));
        
        searchUrl += params.join('&');
        
        // Redirect to search page or show results
        if (query || location || category) {
            window.location.href = searchUrl;
        } else {
            alert('Silakan masukkan kata kunci pencarian');
        }
    }
</script>

<script>
function globalSearch(e) {
    e.preventDefault();

    const query = document.getElementById('globalSearchQuery').value.trim();
    if (!query) return;

    window.location.href = "search.php?q=" + encodeURIComponent(query);
}
</script>




</body>
</html>