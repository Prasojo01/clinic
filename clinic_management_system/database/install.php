<?php
// Auto Database Installer
// Jalankan file ini sekali untuk setup database otomatis

$host = "localhost";
$username = "root";
$password = "";

try {
    // Connect tanpa database
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Baca SQL file
    $sql = file_get_contents(__DIR__ . '/clinic_db.sql');
    
    // Execute SQL
    $conn->exec($sql);
    
    echo "✅ Database berhasil dibuat dan diinisialisasi!<br>";
    echo "✅ Admin username: admin<br>";
    echo "✅ Admin password: admin123<br>";
    echo "<br>";
    echo "✅ User testing sudah tersedia (password semua: admin123):<br>";
    echo "   - Dokter: dr.john<br>";
    echo "   - Perawat: perawat1<br>";
    echo "   - Apoteker: apoteker1<br>";
    echo "   - Resepsionis: resepsionis1<br>";
    echo "<br>";
    echo "<a href='../index.php'>🏠 Kembali ke Halaman Login</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
