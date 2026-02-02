<?php
include 'config/connection.php';
include 'config/config.php';

// Get all provinces
$provinsi_list = [];
$q = mysqli_query($koneksi, "SELECT id, nama FROM provinsi ORDER BY nama ASC");
while ($row = mysqli_fetch_assoc($q)) {
    $provinsi_list[] = $row;
}

// Get featured wisata
$featured_wisata = [];
$q = mysqli_query($koneksi, "
    SELECT w.*, m.file_path, p.nama as provinsi_nama
    FROM wisata w
    LEFT JOIN media m ON w.id = m.ref_id AND m.ref_table = 'wisata' AND m.is_cover = 1
    LEFT JOIN provinsi p ON w.provinsi_id = p.id
    WHERE w.is_featured = 1 AND w.status = 'aktif'
    ORDER BY w.id DESC
    LIMIT 6
");
while ($row = mysqli_fetch_assoc($q)) {
    $featured_wisata[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Planner - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="view/styles/css/home.style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 20px 80px;
            text-align: center;
            margin-top: 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translate(-50%, -50%);
            z-index: 0;
            object-fit: cover;
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        .hero-section h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .hero-section p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
        }

        .planner-section {
            padding: 60px 20px;
            background: #f9fafb;
        }

        .planner-form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #111827;
            border: 2px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .destinasi-section {
            padding: 60px 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
        }

        .section-header p {
            color: #6b7280;
            font-size: 16px;
        }

        .wisata-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .wisata-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }

        .wisata-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .wisata-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .wisata-card-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .wisata-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .wisata-card-location {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .wisata-card-desc {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 15px;
            flex: 1;
        }

        .wisata-card-link {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .wisata-card-link:hover {
            text-decoration: underline;
        }

        .map-section {
            background: #111827;
            color: white;
            padding: 60px 20px;
        }

        .map-section h2 {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .map-section p {
            text-align: center;
            color: #9ca3af;
            margin-bottom: 30px;
        }

        #map {
            height: 550px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 48px;
            color: #d1d5db;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 28px;
            }

            .form-actions {
                grid-template-columns: 1fr;
            }

            .planner-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<?php include 'view/styles/partials/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="view/styles/assets/pantai_laut_indonesia.mp4" type="video/mp4">
    </video>
    <div class="container">
        <h1>Rencanakan Petualanganmu di Indonesia</h1>
        <p>Temukan destinasi impianmu, buat itinerary, dan jelajahi keindahan Indonesia bersama kami.</p>
        <a href="#planner" class="btn btn-primary" style="font-size: 16px;">
            <i class="fas fa-map"></i> Mulai Rencanakan
        </a>
    </div>
</section>

<!-- Trip Planner Section -->
<section id="planner" class="planner-section">
    <div class="container">
        <div class="section-header">
            <h2>Buat Rencana Perjalananmu</h2>
            <p>Pilih provinsi dan kota tujuan, lihat rekomendasi tempat wisata, lalu susun itinerary sesuai keinginanmu.</p>
        </div>

        <div class="planner-form">
            <form id="plannerForm">
                <div class="form-group">
                    <label for="provinsi">Pilih Provinsi</label>
                    <select id="provinsi" name="provinsi" required>
                        <option value="">-- Pilih Provinsi --</option>
                        <?php foreach ($provinsi_list as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kota">Pilih Kota / Kabupaten</label>
                    <select id="kota" name="kota" required>
                        <option value="">-- Pilih Kota --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="durasi">Durasi Perjalanan (Hari)</label>
                    <input type="number" id="durasi" name="durasi" min="1" max="30" value="3" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tampilkan Destinasi
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Featured Destinations Section -->
<section class="destinasi-section">
    <div class="container">
        <div class="section-header">
            <h2>Destinasi Populer</h2>
            <p>Pilihan terbaik dari berbagai provinsi di Indonesia</p>
        </div>

        <?php if (!empty($featured_wisata)): ?>
        <div class="wisata-grid">
            <?php foreach ($featured_wisata as $w): ?>
            <a href="detail-wisata.php?id=<?= $w['id'] ?>" class="wisata-card">
                <img src="<?= !empty($w['file_path']) ? $w['file_path'] : 'https://via.placeholder.com/300x200?text=' . urlencode($w['nama']) ?>" 
                     alt="<?= htmlspecialchars($w['nama']) ?>" 
                     class="wisata-card-image">
                <div class="wisata-card-body">
                    <h3 class="wisata-card-title"><?= htmlspecialchars($w['nama']) ?></h3>
                    <p class="wisata-card-location">
                        <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($w['provinsi_nama']) ?>
                    </p>
                    <p class="wisata-card-desc">
                        <?= htmlspecialchars(substr($w['deskripsi'] ?? '', 0, 100)) ?>...
                    </p>
                    <span class="wisata-card-link">
                        Lihat Detail <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada destinasi populer. Silakan kembali lagi nanti.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <h2>Jelajahi Indonesia Lewat Peta</h2>
        <p>Klik provinsi untuk menemukan destinasi wisata terbaik</p>
        <div id="map"></div>
    </div>
</section>

<?php include 'view/styles/partials/footer.php'; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Load kota ketika provinsi dipilih
document.getElementById('provinsi').addEventListener('change', function() {
    const provinsiId = this.value;
    const kotaSelect = document.getElementById('kota');
    
    kotaSelect.innerHTML = '<option value="">-- Pilih Kota --</option>';
    
    if (provinsiId) {
        fetch('admin/get-data.php?type=kota&provinsi_id=' + provinsiId)
            .then(response => response.json())
            .then(data => {
                data.forEach(kota => {
                    const option = document.createElement('option');
                    option.value = kota.id;
                    option.textContent = kota.nama;
                    kotaSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    }
});

// Handle form submission
document.getElementById('plannerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const provinsiId = document.getElementById('provinsi').value;
    const kotaId = document.getElementById('kota').value;
    const durasi = document.getElementById('durasi').value;
    
    if (provinsiId && kotaId) {
        window.location.href = `detail-kota.php?id=${kotaId}&durasi=${durasi}`;
    } else {
        alert('Silakan pilih provinsi dan kota terlebih dahulu');
    }
});

// Initialize map
const map = L.map('map').setView([-2.5489, 118.0149], 4);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);

// Add markers for provinces
const provinceCoordinates = {
    'Aceh': [-5.5, 95.3],
    'Sumatera Utara': [2.1, 99.5],
    'Sumatera Barat': [-0.9, 100.5],
    'Riau': [0.5, 101.5],
    'Jambi': [-1.6, 103.6],
    'Sumatera Selatan': [-3.7, 104.7],
    'Bengkulu': [-3.8, 102.2],
    'Lampung': [-4.6, 105.2],
    'Kepulauan Bangka Belitung': [-2.7, 107.6],
    'Kepulauan Riau': [0.9, 104.6],
    'DKI Jakarta': [-6.2, 106.8],
    'Jawa Barat': [-6.9, 107.6],
    'Jawa Tengah': [-7.1, 110.4],
    'DI Yogyakarta': [-7.8, 110.4],
    'Jawa Timur': [-7.2, 112.7],
    'Banten': [-6.4, 106.0],
    'Bali': [-8.6, 115.2],
    'Nusa Tenggara Barat': [-8.6, 117.3],
    'Nusa Tenggara Timur': [-8.6, 121.9],
    'Kalimantan Barat': [0.0, 111.5],
    'Kalimantan Tengah': [-1.7, 113.5],
    'Kalimantan Selatan': [-3.5, 115.0],
    'Kalimantan Timur': [0.5, 116.5],
    'Kalimantan Utara': [3.0, 117.0],
    'Sulawesi Utara': [1.5, 124.8],
    'Sulawesi Tengah': [-1.4, 121.8],
    'Sulawesi Selatan': [-5.1, 119.4],
    'Sulawesi Tenggara': [-4.0, 122.2],
    'Gorontalo': [0.5, 123.0],
    'Sulawesi Barat': [-2.1, 119.2],
    'Maluku': [-3.2, 129.8],
    'Maluku Utara': [1.5, 127.8],
    'Papua Barat': [-1.3, 133.8],
    'Papua': [-4.0, 137.0]
};

const provincesData = <?php
$res = mysqli_query($koneksi, "SELECT id, nama FROM provinsi ORDER BY nama ASC");
$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
echo json_encode($data);
?>;

provincesData.forEach(province => {
    const coords = provinceCoordinates[province.nama];
    if (coords) {
        L.circleMarker(coords, {
            radius: 8,
            fillColor: '#667eea',
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.8
        }).bindPopup(`<strong>${province.nama}</strong><br><a href="detail-provinsi.php?id=${province.id}">Lihat Detail</a>`)
          .addTo(map);
    }
});
</script>
</body>
</html>