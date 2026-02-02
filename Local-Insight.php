<?php
require_once __DIR__ . '/config/connection.php';
require_once __DIR__ . '/config/config.php';

// Set page variables
$page_title = SITE_NAME . ' - Local Insights';
$current_page = 'insight';
$base_url = './insight';

// Ambil data artikel dari database dengan gambar dari table media
$query = "
    SELECT a.id, a.judul, a.konten, a.kategori, a.created_at, a.penulis,
           m.file_path as gambar
    FROM artikel a
    LEFT JOIN media m ON a.id = m.ref_id AND m.ref_table = 'artikel' AND m.is_cover = 1
    WHERE a.status = 'publish'
    ORDER BY a.created_at DESC
";
$result = mysqli_query($koneksi, $query);
$articles = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $articles[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="view/styles/css/LocalInsight.style.css">
</head>
<body>
    <?php include __DIR__ . '/view/styles/partials/header.php'; ?>

    <!-- ================= LOCAL INSIGHTS PAGE ================= -->
    <div class="insight-container">
        <section class="insight-hero">
            <div class="insight-hero-content">
                <h1>Artikel & Wawasan Lokal</h1>
                <p>Jelajahi kisah-kisah menarik, tips perjalanan, dan wawasan budaya mendalam tentang Indonesia</p>
            </div>
        </section>

        <div class="articles-container">
            <section class="articles-grid">
                <?php
                if (!empty($articles)) {
                    foreach ($articles as $article) {
                        $gambar = !empty($article['gambar']) ? $article['gambar'] : 'https://via.placeholder.com/320x250?text=' . urlencode($article['judul']);
                        $tanggal = date('d M Y', strtotime($article['created_at']));
                        $deskripsi = substr(strip_tags($article['konten']), 0, 150) . '...';
                        ?>
                        <article class="article-card">
                            <div class="article-image">
                                <img src="<?php echo htmlspecialchars($gambar); ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                                <span class="article-category"><?php echo htmlspecialchars($article['kategori']); ?></span>
                            </div>
                            <div class="article-content">
                                <h3><?php echo htmlspecialchars($article['judul']); ?></h3>
                                <div class="article-meta">
                                    <span class="article-meta-item"><i class="far fa-calendar"></i> <?php echo $tanggal; ?></span>
                                    <span class="article-meta-item"><i class="far fa-user"></i> <?php echo htmlspecialchars($article['penulis']); ?></span>
                                </div>
                                <p class="article-description"><?php echo htmlspecialchars($deskripsi); ?></p>
                                <a href="detail-artikel.php?id=<?php echo $article['id']; ?>" class="read-more-btn">Baca Selengkapnya →</a>
                            </div>
                        </article>
                        <?php
                    }
                } else {
                    echo '<div style="grid-column: 1/-1; text-align: center; padding: 40px;"><p>Belum ada artikel yang tersedia.</p></div>';
                }
                ?>
            </section>
        </div>
    </div>

    <?php include __DIR__ . '/view/styles/partials/footer.php'; ?>
</body>
</html>