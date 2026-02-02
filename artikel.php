<?php
include 'config/connection.php';
include 'config/config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

$q = mysqli_query($koneksi, "
    SELECT a.*, COUNT(*) OVER() as total_count,
           m.file_path as cover_image
    FROM artikel a
    LEFT JOIN media m ON a.id = m.ref_id AND m.ref_table = 'artikel' AND m.is_cover = 1
    WHERE a.status = 'publish' 
    ORDER BY a.created_at DESC
    LIMIT $per_page OFFSET $offset
");

$artikel_list = [];
$total = 0;
if ($q) {
    while ($row = mysqli_fetch_assoc($q)) {
        $artikel_list[] = $row;
        if ($total == 0) {
            $total = $row['total_count'];
        }
    }
}

$total_pages = ceil($total / $per_page);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Artikel - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<div class="container" style="padding-top: 100px;">
    <div class="section-header">
        <div>
            <h1>Daftar Artikel</h1>
            <p class="section-subtitle">Temukan artikel menarik tentang wisata dan budaya Indonesia</p>
        </div>
    </div>

    <?php if (empty($artikel_list)): ?>
        <p style="text-align: center; color: #999; padding: 40px;">Tidak ada artikel tersedia</p>
    <?php else: ?>
        <div class="blog-content" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">
            <?php foreach ($artikel_list as $artikel): ?>
            <a href="detail-artikel.php?id=<?= $artikel['id'] ?>" style="text-decoration: none; color: inherit;">
                <div class="blog-item" style="height: 100%;">
                    <img src="<?= !empty($artikel['cover_image']) ? $artikel['cover_image'] : 'https://via.placeholder.com/300x200?text=' . urlencode(substr($artikel['judul'], 0, 20)) ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
                    <div class="blog-item-content">
                        <div class="blog-item-badge"><?= htmlspecialchars(strtoupper($artikel['kategori'])) ?></div>
                        <h4><?= htmlspecialchars($artikel['judul']) ?></h4>
                        <p style="color: #6b7280; font-size: 14px; margin: 8px 0;"><?= htmlspecialchars(substr(strip_tags($artikel['konten']), 0, 100)) ?>...</p>
                        <div class="blog-item-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('d/m/Y', strtotime($artikel['created_at'])) ?>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
        <div style="display: flex; justify-content: center; gap: 10px; margin-top: 40px;">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="btn btn-secondary">Sebelumnya</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span style="padding: 10px 16px; background: #3b82f6; color: white; border-radius: 8px;"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>" style="padding: 10px 16px; background: #f3f4f6; color: #111827; border-radius: 8px; text-decoration: none;"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>" class="btn btn-secondary">Selanjutnya</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'view/styles/partials/footer.php'; ?>
</body>
</html>





