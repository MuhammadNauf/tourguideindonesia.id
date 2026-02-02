<?php
include 'config/connection.php';
include 'config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$artikel = null;
if ($id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id = $id AND status = 'publish'");
    if ($q && mysqli_num_rows($q) > 0) {
        $artikel = mysqli_fetch_assoc($q);
    }
}

if (!$artikel) {
    header("Location: artikel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($artikel['judul']) ?> - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<div class="container" style="padding-top: 100px; max-width: 900px;">
    <a href="artikel.php" style="color: #3b82f6; text-decoration: none; margin-bottom: 20px; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel
    </a>
    
    <div style="margin-bottom: 20px;">
        <span style="background: #3b82f6; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
            <?= htmlspecialchars($artikel['kategori']) ?>
        </span>
    </div>
    
    <h1 style="font-size: 2.5rem; margin: 20px 0; line-height: 1.2;"><?= htmlspecialchars($artikel['judul']) ?></h1>
    
    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px; color: #6b7280; font-size: 14px;">
        <span><i class="fas fa-user"></i> <?= htmlspecialchars($artikel['penulis']) ?></span>
        <span><i class="fas fa-calendar"></i> <?= date('d F Y', strtotime($artikel['created_at'])) ?></span>
    </div>
    
    <div style="line-height: 1.8; color: #374151; font-size: 16px; margin-bottom: 40px;">
        <?= nl2br(htmlspecialchars($artikel['konten'])) ?>
    </div>
    
    <div style="border-top: 1px solid #e5e7eb; padding-top: 30px; margin-top: 40px;">
        <h3 style="margin-bottom: 20px;">Artikel Lainnya</h3>
        <a href="artikel.php" style="color: #3b82f6; text-decoration: none;">
            Lihat semua artikel <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<?php include 'view/styles/partials/footer.php'; ?>
</body>
</html>





