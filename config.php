<?php
 $host = "localhost";
 $dbname = "db_pasien";
 $username = "root";
 $password = ""; // Kosongkan jika XAMPP default tidak punya password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>