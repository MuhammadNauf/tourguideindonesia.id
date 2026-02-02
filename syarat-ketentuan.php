<?php
include 'config/connection.php';
include 'config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - <?= SITE_NAME ?></title>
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

        .warning-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .warning-box p {
            margin: 0;
            color: #92400e;
        }
    </style>
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Beranda</a> / 
        <span>Syarat & Ketentuan</span>
    </div>

    <div class="info-container">
        <div class="info-header">
            <h1>Syarat & Ketentuan</h1>
            <p>Harap baca syarat dan ketentuan ini dengan cermat sebelum menggunakan situs web kami</p>
        </div>

        <div class="last-updated">
            <i class="fas fa-calendar"></i> Terakhir diperbarui: <?= date('d F Y') ?>
        </div>

        <div class="warning-box">
            <p><strong>⚠️ Penting:</strong> Dengan mengakses dan menggunakan situs web ini, Anda menerima dan setuju untuk terikat oleh syarat dan ketentuan ini.</p>
        </div>

        <div class="info-section">
            <h2>1. Penggunaan Lisensi</h2>
            <p>
                Izin diberikan untuk sementara, non-eksklusif, dan tidak dapat dialihkan untuk melihat dan menggunakan materi (informasi atau konten) di <?= SITE_NAME ?> untuk tujuan pribadi, non-komersial. Ini adalah pemberian lisensi, bukan transfer kepemilikan, dan di bawah lisensi ini Anda tidak dapat:
            </p>
            <ul>
                <li>Memodifikasi atau menyalin materi</li>
                <li>Menggunakan materi untuk tujuan komersial atau untuk tujuan publik apa pun</li>
                <li>Mencoba mengkompilasi ulang, menerjemahkan, atau membuat karya turunan dari materi apa pun</li>
                <li>Menghapus hak cipta atau pemberitahuan kepemilikan lainnya dari materi</li>
                <li>Mentransfer materi ke orang lain atau "mencerminkan" materi di server lain</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>2. Penafian</h2>
            <p>
                Materi di situs web <?= SITE_NAME ?> disediakan atas dasar "sebagaimana adanya". <?= SITE_NAME ?> tidak memberikan jaminan, tersurat maupun tersirat, dan dengan ini menolak dan membatalkan semua jaminan lainnya termasuk, tanpa batasan, jaminan tersirat atau kondisi kelayakan untuk tujuan tertentu, tidak melanggar hak, atau timbul dari perdagangan, kursus perdagangan, atau penggunaan perdagangan.
            </p>
        </div>

        <div class="info-section">
            <h2>3. Batasan Tanggung Jawab</h2>
            <p>
                Dalam hal apa pun <?= SITE_NAME ?> atau pemasoknya tidak akan bertanggung jawab atas kerusakan apa pun (termasuk, tanpa batasan, kerusakan untuk kehilangan data atau keuntungan, atau karena gangguan bisnis) yang timbul dari penggunaan atau ketidakmampuan menggunakan materi di <?= SITE_NAME ?>, bahkan jika <?= SITE_NAME ?> atau perwakilan resmi <?= SITE_NAME ?> telah diberitahu secara lisan atau tertulis tentang kemungkinan kerusakan tersebut.
            </p>
        </div>

        <div class="info-section">
            <h2>4. Akurasi Materi</h2>
            <p>
                Materi yang muncul di situs web <?= SITE_NAME ?> mungkin mencakup kesalahan teknis, tipografi, atau fotografi. <?= SITE_NAME ?> tidak menjamin bahwa materi apa pun di situs webnya akurat, lengkap, atau terkini. <?= SITE_NAME ?> dapat membuat perubahan pada materi yang terdapat di situs webnya kapan saja tanpa pemberitahuan.
            </p>
        </div>

        <div class="info-section">
            <h2>5. Materi Referensi</h2>
            <p>
                Materi referensi di situs web <?= SITE_NAME ?> tidak harus mencakup semua informasi yang tersedia tentang topik tertentu. Materi referensi mungkin tidak mencakup informasi terbaru. Materi referensi disediakan untuk tujuan informasi saja.
            </p>
        </div>

        <div class="info-section">
            <h2>6. Tautan Situs</h2>
            <p>
                <?= SITE_NAME ?> belum meninjau semua situs yang ditautkan ke situs webnya dan tidak bertanggung jawab atas konten situs tertaut apa pun. Penyertaan tautan apa pun tidak menyiratkan persetujuan oleh <?= SITE_NAME ?> dari situs tersebut. Penggunaan situs web tertaut apa pun adalah atas risiko pengguna sendiri.
            </p>
        </div>

        <div class="info-section">
            <h2>7. Modifikasi Syarat Layanan</h2>
            <p>
                <?= SITE_NAME ?> dapat merevisi syarat dan ketentuan layanannya untuk situs webnya kapan saja tanpa pemberitahuan. Dengan menggunakan situs web ini, Anda setuju untuk terikat oleh versi syarat dan ketentuan ini yang berlaku saat ini.
            </p>
        </div>

        <div class="info-section">
            <h2>8. Hukum yang Mengatur</h2>
            <p>
                Syarat dan ketentuan ini dan setiap perjanjian terpisah di mana kami memberikan layanan kepada Anda diatur oleh dan ditafsirkan sesuai dengan hukum Republik Indonesia, dan Anda secara tidak dapat dibatalkan menyetujui untuk tunduk pada yurisdiksi eksklusif dari pengadilan yang terletak di Indonesia.
            </p>
        </div>

        <div class="info-section">
            <h2>9. Konten Pengguna</h2>
            <p>
                Dalam syarat dan ketentuan ini, "Konten Pengguna" berarti materi apa pun (termasuk tetapi tidak terbatas pada teks, gambar, audio, video, dan data) yang Anda kirimkan, posting, atau tampilkan di situs web kami. Dengan mengirimkan Konten Pengguna, Anda memberikan kepada kami lisensi non-eksklusif, bebas royalti, dapat dialihkan, dapat disublisensikan, dan dapat dilisensikan di seluruh dunia untuk menggunakan, menyalin, memodifikasi, dan menampilkan Konten Pengguna tersebut.
            </p>
        </div>

        <div class="info-section">
            <h2>10. Larangan Perilaku</h2>
            <p>Anda tidak boleh menggunakan situs web kami untuk:</p>
            <ul>
                <li>Melakukan aktivitas ilegal atau tidak sah</li>
                <li>Mengganggu atau mengganggu layanan kami</li>
                <li>Mengirim spam, phishing, atau konten berbahaya</li>
                <li>Melanggar hak kekayaan intelektual kami atau orang lain</li>
                <li>Mengumpulkan atau melacak informasi pribadi orang lain tanpa persetujuan</li>
                <li>Membuat ancaman atau konten yang menyinggung</li>
            </ul>
        </div>

        <div class="info-section">
            <h2>11. Hubungi Kami</h2>
            <p>
                Jika Anda memiliki pertanyaan tentang syarat dan ketentuan ini, silakan hubungi kami di:
            </p>
            <ul>
                <li><strong>Email:</strong> legal@tourguide.id</li>
                <li><strong>Telepon:</strong> +62 812 3456 7890</li>
                <li><strong>Alamat:</strong> Jl. Contoh No. 123, Padang, Sumatera Barat</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'view/styles/partials/footer.php'; ?>
</body>
</html>
