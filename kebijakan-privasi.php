<?php
include 'config/connection.php';
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - <?= SITE_NAME ?></title>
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

        .info-section h3 {
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin-top: 20px;
            margin-bottom: 10px;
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
            content: "•";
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

        .last-updated {
            background: #f0f4ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            color: #667eea;
            font-size: 14px;
        }
    </style>
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a> / 
        <span>Kebijakan Privasi</span>
    </div>

    <div class="info-container">
        <div class="info-header">
            <h1>Kebijakan Privasi</h1>
            <p>Kami menghormati privasi Anda dan berkomitmen untuk melindungi data pribadi Anda</p>
        </div>

        <div class="last-updated">
            <i class="fas fa-calendar"></i> Terakhir diperbarui: <?= date('d F Y') ?>
        </div>

        <div class="info-section">
            <h2>1. Pendahuluan</h2>
            <p>
                Tour Guide Indonesia ("kami", "kami", atau "perusahaan kami") mengoperasikan situs web <?= SITE_NAME ?>. Halaman ini menginformasikan Anda tentang kebijakan privasi kami mengenai pengumpulan, penggunaan, dan pengungkapan data pribadi Anda ketika Anda menggunakan situs web kami.
            </p>
        </div>

        <div class="info-section">
            <h2>2. Informasi yang Kami Kumpulkan</h2>
            <h3>Informasi yang Anda Berikan Secara Langsung:</h3>
            <ul>
                <li>Nama dan alamat email saat Anda mendaftar atau menghubungi kami</li>
                <li>Informasi profil seperti foto, bio, dan preferensi wisata</li>
                <li>Pesan dan komentar yang Anda kirimkan melalui formulir kontak</li>
                <li>Informasi pembayaran jika Anda melakukan transaksi melalui platform kami</li>
            </ul>

            <h3>Informasi yang Dikumpulkan Secara Otomatis:</h3>
            <ul>
                <li>Data log server seperti alamat IP, jenis browser, dan halaman yang dikunjungi</li>
                <li>Cookie dan teknologi pelacakan serupa untuk meningkatkan pengalaman pengguna</li>
                <li>Informasi perangkat seperti sistem operasi dan jenis perangkat</li>
                <li>Data analitik tentang cara Anda menggunakan situs web kami</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>3. Penggunaan Informasi</h2>
            <p>Kami menggunakan informasi yang dikumpulkan untuk:</p>
            <ul>
                <li>Menyediakan, memelihara, dan meningkatkan layanan kami</li>
                <li>Mengirimkan notifikasi dan pembaruan tentang layanan kami</li>
                <li>Merespons pertanyaan dan permintaan Anda</li>
                <li>Menganalisis penggunaan situs web untuk meningkatkan pengalaman pengguna</li>
                <li>Mencegah penipuan dan melindungi keamanan situs web</li>
                <li>Mematuhi kewajiban hukum dan peraturan yang berlaku</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>4. Keamanan Data</h2>
            <p>
                Kami mengambil langkah-langkah keamanan yang wajar untuk melindungi informasi pribadi Anda dari akses, perubahan, pengungkapan, atau penghancuran yang tidak sah. Namun, tidak ada metode transmisi melalui Internet atau metode penyimpanan elektronik yang 100% aman.
            </p>
        </div>

        <div class="info-section">
            <h2>5. Berbagi Informasi</h2>
            <p>
                Kami tidak menjual, memperdagangkan, atau menyewakan informasi pribadi Anda kepada pihak ketiga. Kami hanya dapat membagikan informasi Anda dengan:
            </p>
            <ul>
                <li>Penyedia layanan yang membantu kami mengoperasikan situs web kami</li>
                <li>Mitra bisnis kami dengan persetujuan Anda</li>
                <li>Otoritas hukum jika diperlukan oleh hukum</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>6. Cookie</h2>
            <p>
                Situs web kami menggunakan cookie untuk meningkatkan pengalaman pengguna. Anda dapat mengatur browser Anda untuk menolak cookie, tetapi ini mungkin mempengaruhi fungsionalitas situs web kami.
            </p>
        </div>

        <div class="info-section">
            <h2>7. Hak Anda</h2>
            <p>Anda memiliki hak untuk:</p>
            <ul>
                <li>Mengakses data pribadi Anda yang kami simpan</li>
                <li>Meminta koreksi data yang tidak akurat</li>
                <li>Meminta penghapusan data pribadi Anda</li>
                <li>Membatasi penggunaan data pribadi Anda</li>
                <li>Menarik persetujuan Anda kapan saja</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>8. Perubahan Kebijakan Privasi</h2>
            <p>
                Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Kami akan memberi tahu Anda tentang perubahan apa pun dengan memposting kebijakan privasi baru di halaman ini dan memperbarui tanggal "Terakhir diperbarui".
            </p>
        </div>

        <div class="info-section">
            <h2>9. Hubungi Kami</h2>
            <p>
                Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami di:
            </p>
            <ul>
                <li><strong>Email:</strong> privacy@tourguide.id</li>
                <li><strong>Telepon:</strong> +62 812 3456 7890</li>
                <li><strong>Alamat:</strong> Jl. Contoh No. 123, Padang, Sumatera Barat</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'view/styles/partials/footer.php'; ?>
</body>
</html>
