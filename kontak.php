<?php
include 'config/connection.php';
include 'config/config.php';

// Proses form pengaduan
$pesan_status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    
    // Validasi input
    if (empty($nama) || empty($email) || empty($pesan)) {
        $pesan_status = '<div style="color: #dc2626; padding: 10px; background: #fee2e2; border-radius: 8px; margin-bottom: 15px;">Semua field harus diisi!</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_status = '<div style="color: #dc2626; padding: 10px; background: #fee2e2; border-radius: 8px; margin-bottom: 15px;">Format email tidak valid!</div>';
    } else {
        // Insert ke database
        $stmt = $conn->prepare("INSERT INTO pengaduan (nama, email, pesan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $pesan);
        
        if ($stmt->execute()) {
            $pesan_status = '<div style="color: #16a34a; padding: 10px; background: #dcfce7; border-radius: 8px; margin-bottom: 15px;">Pesan Anda berhasil dikirim! Terima kasih telah menghubungi kami.</div>';
        } else {
            $pesan_status = '<div style="color: #dc2626; padding: 10px; background: #fee2e2; border-radius: 8px; margin-bottom: 15px;">Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.</div>';
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - <?= SITE_NAME ?></title>

    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .contact-container {
            max-width: 1100px;
            margin: 80px auto;
            padding: 20px;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .contact-header h1 {
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .contact-header p {
            color: #6b7280;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .contact-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .contact-box h2 {
            margin-bottom: 20px;
            font-size: 22px;
        }

        .contact-item {
            display: flex;
            gap: 15px;
            margin-bottom: 18px;
            color: #374151;
        }

        .contact-item i {
            font-size: 20px;
            color: #2563eb;
            margin-top: 3px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .contact-form button {
            background: #2563eb;
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .contact-form button:hover {
            background: #1e40af;
        }

        .map-box iframe {
            width: 100%;
            height: 280px;
            border-radius: 12px;
            border: none;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .contact-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="contact-container">

    <div class="contact-header">
        <h1>Hubungi Kami</h1>
        <p>Butuh bantuan atau ingin bekerja sama? Silakan hubungi kami melalui informasi di bawah ini.</p>
    </div>

    <div class="contact-content">

        <!-- INFO KONTAK -->
        <div class="contact-box">
            <h2>Informasi Kontak</h2>

            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Alamat</strong><br>
                    Perum Nuansa Indah 3 Blok N No.11, Kota Padang, Sumatera Barat 25175
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email</strong><br>
                    support@<?= strtolower(SITE_NAME) ?>.com
                </div>
            </div>

            <div class="contact-item">
                <i class="fab fa-whatsapp"></i>
                <div>
                    <strong>WhatsApp</strong><br>
                    <a href="https://wa.me/6282363254643" target="_blank">+6282363254643</a>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Jam Operasional</strong><br>
                    Senin – Jumat : 08.00 – 17.00 WIB
                </div>
            </div>

            <div class="map-box">
                <iframe 
                    src="https://www.google.com/maps?q=-0.8554747,100.37333916&output=embed"
                    loading="lazy">
                </iframe>
            </div>
        </div>

        <!-- FORM KONTAK -->
        <div class="contact-box">
            <h2>Kirim Pesan</h2>
            
            <?php echo $pesan_status; ?>

            <form class="contact-form" method="post" action="">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="pesan" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
                <button type="submit">Kirim Pesan</button>
            </form>

            <p style="margin-top:15px;font-size:13px;color:#6b7280">
                * Pesan Anda akan disimpan dan kami akan meresponnya secepatnya.
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/view/styles/partials/footer.php'; ?>

</body>
</html>
