<?php
header('Content-Type: application/json');
require 'config.php';

// Ambil data JSON dari JavaScript
 $data = json_decode(file_get_contents("php://input"), true);
 $nama = $data['nama'] ?? '';
 $email = $data['email'] ?? '';
 $password = $data['password'] ?? '';

if (empty($nama) || empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

// Cek apakah email sudah terdaftar
 $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
 $stmt->execute([$email]);

if ($stmt->fetch()) {
    echo json_encode(['status' => 'error', 'message' => 'Email sudah terdaftar']);
    exit;
}

// Hash password untuk keamanan (JANGAN simpan password plain text)
 $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database
 $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
if ($stmt->execute([$nama, $email, $hashedPassword])) {
    echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Registrasi gagal, coba lagi']);
}
?>