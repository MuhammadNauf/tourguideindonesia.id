<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$password = "";
$db = "db_tour_guide_ind";

$koneksi = mysqli_connect($host, $user, $password, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");

echo "=== STRUKTUR TABEL PENGINAPAN ===\n\n";

// Metode 1: DESCRIBE
echo "Metode 1: DESCRIBE penginapan\n";
echo "================================\n";
$result = mysqli_query($koneksi, "DESCRIBE penginapan");

if ($result) {
    echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", "Field", "Type", "Null", "Key", "Default", "Extra");
    echo str_repeat("-", 90) . "\n";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", 
            $row['Field'],
            $row['Type'],
            $row['Null'],
            $row['Key'],
            $row['Default'] ?? 'NULL',
            $row['Extra']
        );
    }
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}

echo "\n\n";

// Metode 2: SHOW COLUMNS
echo "Metode 2: SHOW COLUMNS FROM penginapan\n";
echo "========================================\n";
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM penginapan");

if ($result) {
    echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", "Field", "Type", "Null", "Key", "Default", "Extra");
    echo str_repeat("-", 90) . "\n";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", 
            $row['Field'],
            $row['Type'],
            $row['Null'],
            $row['Key'],
            $row['Default'] ?? 'NULL',
            $row['Extra']
        );
    }
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}

echo "\n\n";

// Metode 3: Information Schema
echo "Metode 3: Information Schema\n";
echo "=============================\n";
$result = mysqli_query($koneksi, "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, COLUMN_DEFAULT, EXTRA FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'penginapan' AND TABLE_SCHEMA = '$db'");

if ($result) {
    echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", "Column", "Type", "Nullable", "Key", "Default", "Extra");
    echo str_repeat("-", 90) . "\n";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo sprintf("%-20s %-15s %-10s %-10s %-15s %-20s\n", 
            $row['COLUMN_NAME'],
            $row['COLUMN_TYPE'],
            $row['IS_NULLABLE'],
            $row['COLUMN_KEY'],
            $row['COLUMN_DEFAULT'] ?? 'NULL',
            $row['EXTRA']
        );
    }
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}

echo "\n\n";

// Metode 4: Tampilkan CREATE TABLE statement
echo "Metode 4: CREATE TABLE Statement\n";
echo "==================================\n";
$result = mysqli_query($koneksi, "SHOW CREATE TABLE penginapan");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo $row['Create Table'] . "\n";
} else {
    echo "Error: " . mysqli_error($koneksi) . "\n";
}

mysqli_close($koneksi);
?>
