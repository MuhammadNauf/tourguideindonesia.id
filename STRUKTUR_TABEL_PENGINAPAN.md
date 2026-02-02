# Struktur Tabel Penginapan - Database db_tour_guide_ind

## Daftar Kolom Tabel Penginapan

| No | Nama Kolom | Tipe Data | Null | Key | Default | Extra |
|----|-----------|-----------|------|-----|---------|-------|
| 1 | id | int(11) | NO | PRI | NULL | auto_increment |
| 2 | id_provinsi | int(11) | NO | MUL | NULL | - |
| 3 | id_kota | int(11) | NO | MUL | NULL | - |
| 4 | id_wisata | int(11) | YES | MUL | NULL | - |
| 5 | id_bandara | int(11) | YES | MUL | NULL | - |
| 6 | nama_penginapan | varchar(150) | NO | - | NULL | - |
| 7 | deskripsi | text | YES | - | NULL | - |
| 8 | alamat | text | YES | - | NULL | - |
| 9 | latitude | decimal(10,7) | YES | - | NULL | - |
| 10 | longitude | decimal(10,7) | YES | - | NULL | - |
| 11 | harga_mulai | int(11) | YES | - | NULL | - |
| 12 | tipe | enum('hotel','homestay','villa','guesthouse','resort') | YES | - | 'hotel' | - |
| 13 | status | enum('aktif','nonaktif') | YES | - | 'aktif' | - |
| 14 | created_at | timestamp | NO | - | current_timestamp() | - |
| 15 | updated_at | timestamp | NO | - | current_timestamp() | on update current_timestamp() |

## Penjelasan Kolom

### Kolom Utama
- **id**: Primary key, auto increment
- **id_provinsi**: Foreign key ke tabel provinsi (wajib)
- **id_kota**: Foreign key ke tabel kota (wajib)
- **id_wisata**: Foreign key ke tabel wisata (opsional)
- **id_bandara**: Foreign key ke tabel bandara (opsional)

### Kolom Data Penginapan
- **nama_penginapan**: Nama penginapan (varchar 150 karakter, wajib)
- **deskripsi**: Deskripsi penginapan (text, opsional)
- **alamat**: Alamat lengkap (text, opsional)
- **latitude**: Koordinat latitude (decimal, opsional)
- **longitude**: Koordinat longitude (decimal, opsional)
- **harga_mulai**: Harga mulai per malam (int, opsional)
- **tipe**: Tipe penginapan - enum: hotel, homestay, villa, guesthouse, resort (default: 'hotel')
- **status**: Status penginapan - enum: aktif, nonaktif (default: 'aktif')

### Kolom Timestamp
- **created_at**: Waktu pembuatan record (auto: current_timestamp)
- **updated_at**: Waktu update terakhir (auto: current_timestamp on update)

## Foreign Keys (Relasi)
```
fk_penginapan_provinsi: id_provinsi → provinsi.id (ON UPDATE CASCADE)
fk_penginapan_kota: id_kota → kota.id (ON UPDATE CASCADE)
fk_penginapan_wisata: id_wisata → wisata.id (ON DELETE SET NULL ON UPDATE CASCADE)
fk_penginapan_bandara: id_bandara → bandara.id (ON DELETE SET NULL ON UPDATE CASCADE)
```

## MASALAH DITEMUKAN DI FILE admin/pages/penginapan.php

### ❌ PERBEDAAN KOLOM YANG MENYEBABKAN ERROR

File `admin/pages/penginapan.php` menggunakan kolom yang **TIDAK SESUAI** dengan struktur tabel aktual:

#### Kolom yang Digunakan di File (SALAH):
```php
$nama_penginapan = $_POST['nama_penginapan'];
$kota_id = $_POST['kota_id'];              // ❌ SALAH! Seharusnya id_kota
$deskripsi = $_POST['deskripsi'];
$alamat = $_POST['alamat'];
$kontak = $_POST['kontak'];                // ❌ TIDAK ADA DI TABEL!
$harga_per_malam = $_POST['harga_per_malam']; // ❌ SALAH! Seharusnya harga_mulai
$fasilitas = $_POST['fasilitas'];          // ❌ TIDAK ADA DI TABEL!
$status = $_POST['status'];
```

#### Kolom Aktual di Database:
- ✅ `id_provinsi` (wajib)
- ✅ `id_kota` (bukan `kota_id`)
- ✅ `id_wisata` (opsional)
- ✅ `id_bandara` (opsional)
- ✅ `nama_penginapan`
- ✅ `deskripsi`
- ✅ `alamat`
- ✅ `latitude` (opsional)
- ✅ `longitude` (opsional)
- ✅ `harga_mulai` (bukan `harga_per_malam`)
- ✅ `tipe` (enum: hotel, homestay, villa, guesthouse, resort)
- ✅ `status` (enum: aktif, nonaktif)
- ❌ `kontak` - TIDAK ADA
- ❌ `fasilitas` - TIDAK ADA

## SOLUSI

### 1. Update Query INSERT
```php
$query = "INSERT INTO penginapan (id_provinsi, id_kota, nama_penginapan, deskripsi, alamat, latitude, longitude, harga_mulai, tipe, status) 
         VALUES ($id_provinsi, $id_kota, '$nama_penginapan', '$deskripsi', '$alamat', $latitude, $longitude, $harga_mulai, '$tipe', '$status')";
```

### 2. Update Query UPDATE
```php
$query = "UPDATE penginapan SET 
         id_provinsi = $id_provinsi,
         id_kota = $id_kota, 
         nama_penginapan = '$nama_penginapan', 
         deskripsi = '$deskripsi', 
         alamat = '$alamat',
         latitude = $latitude,
         longitude = $longitude,
         harga_mulai = $harga_mulai,
         tipe = '$tipe',
         status = '$status' 
         WHERE id = $id";
```

### 3. Update Form HTML
- Ganti `kota_id` dengan `id_kota`
- Ganti `harga_per_malam` dengan `harga_mulai`
- Tambahkan field untuk `id_provinsi`
- Tambahkan field untuk `latitude` dan `longitude`
- Tambahkan field untuk `tipe` (select: hotel, homestay, villa, guesthouse, resort)
- Hapus field `kontak` dan `fasilitas` (tidak ada di database)

### 4. Update Query SELECT
```php
$query = "SELECT p.*, k.nama as kota_nama, pr.nama as provinsi 
         FROM penginapan p 
         LEFT JOIN kota k ON k.id = p.id_kota
         LEFT JOIN provinsi pr ON pr.id = p.id_provinsi
         ORDER BY pr.nama ASC, k.nama ASC, p.nama_penginapan ASC";
```

## CREATE TABLE Statement (Referensi)
```sql
CREATE TABLE `penginapan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_provinsi` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `id_wisata` int(11) DEFAULT NULL,
  `id_bandara` int(11) DEFAULT NULL,
  `nama_penginapan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `harga_mulai` int(11) DEFAULT NULL,
  `tipe` enum('hotel','homestay','villa','guesthouse','resort') DEFAULT 'hotel',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_penginapan_provinsi` (`id_provinsi`),
  KEY `fk_penginapan_kota` (`id_kota`),
  KEY `fk_penginapan_wisata` (`id_wisata`),
  KEY `fk_penginapan_bandara` (`id_bandara`),
  CONSTRAINT `fk_penginapan_bandara` FOREIGN KEY (`id_bandara`) REFERENCES `bandara` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_penginapan_kota` FOREIGN KEY (`id_kota`) REFERENCES `kota` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_penginapan_provinsi` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_penginapan_wisata` FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
```
