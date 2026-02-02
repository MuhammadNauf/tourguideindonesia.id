<?php
include 'config/connection.php';
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .info-container {
            max-width: 900px;
            margin: 60px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .info-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .info-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
        }

        .info-header p {
            color: #6b7280;
            font-size: 16px;
        }

        .info-section {
            margin-bottom: 30px;
        }

        .info-section h2 {
            font-size: 20px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 15px;
        }

        .info-section p {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .info-section ul {
            list-style: none;
            padding-left: 0;
        }

        .info-section li {
            color: #4b5563;
            line-height: 1.8;
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }

        .info-section li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #667eea;
            font-weight: bold;
        }

        .breadcrumb {
            margin-bottom: 30px;
            padding: 20px 40px;
            background: #f9fafb;
            border-radius: 8px;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a> / 
        <span>Tentang Kami</span>
    </div>

    <div class="info-container">
        <div class="info-header">
            <h1>Tentang Kami</h1>
            <p>Mengenal lebih jauh tentang Tour Guide Indonesia</p>
        </div>

        <div class="info-section">
            <h2><i class="fas fa-info-circle"></i> Siapa Kami?</h2>
            <p>
                Tour Guide Indonesia adalah platform informasi wisata terpercaya yang didedikasikan untuk membantu Anda menjelajahi keindahan Indonesia, khususnya Sumatera Barat. Kami menyediakan panduan lengkap, informasi destinasi wisata, akomodasi, kuliner lokal, dan berbagai layanan travel yang Anda butuhkan.
            </p>
        </div>

        <div class="info-section">
            <h2><i class="fas fa-target"></i> Misi Kami</h2>
            <p>
                Misi kami adalah memberdayakan wisatawan dengan informasi akurat dan terpercaya tentang destinasi wisata di Indonesia. Kami berkomitmen untuk:
            </p>
            <ul>
                <li>Menyediakan panduan wisata yang komprehensif dan mudah diakses</li>
                <li>Membantu wisatawan menemukan pengalaman wisata terbaik</li>
                <li>Mendukung pengembangan pariwisata lokal dan berkelanjutan</li>
                <li>Memberikan informasi real-time tentang destinasi, akomodasi, dan layanan wisata</li>
                <li>Membangun komunitas wisatawan yang saling berbagi pengalaman</li>
            </ul>
        </div>

        <div class="info-section">
            <h2><i class="fas fa-eye"></i> Visi Kami</h2>
            <p>
                Menjadi platform informasi wisata terdepan di Indonesia yang dipercaya oleh jutaan wisatawan untuk merencanakan dan menikmati perjalanan mereka dengan pengalaman terbaik.
            </p>
        </div>

        <div class="info-section">
            <h2><i class="fas fa-star"></i> Mengapa Memilih Kami?</h2>
            <ul>
                <li>Informasi lengkap dan terpercaya tentang destinasi wisata</li>
                <li>Database akomodasi dan restoran yang terus diperbarui</li>
                <li>Panduan wisata dari para ahli dan pengalaman lokal</li>
                <li>Interface yang user-friendly dan mudah digunakan</li>
                <li>Dukungan pelanggan yang responsif dan membantu</li>
                <li>Konten yang selalu fresh dan relevan</li>
            </ul>
        </div>

        <div class="info-section">
            <h2><i class="fas fa-handshake"></i> Komitmen Kami</h2>
            <p>
                Kami berkomitmen untuk terus berinovasi dan meningkatkan layanan kami demi kepuasan Anda. Setiap feedback dan saran dari Anda sangat berharga bagi kami untuk terus berkembang dan memberikan yang terbaik.
            </p>
        </div>
    </div>
</div>

<?php include 'view/styles/partials/footer.php'; ?>
</body>
</html>
