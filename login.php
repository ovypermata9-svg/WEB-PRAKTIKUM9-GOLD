<?php
header('Content-Type: application/json');
require 'config.php';

// Ambil data JSON dari JavaScript
 $data = json_decode(file_get_contents("php://input"), true);
 $email = $data['email'] ?? '';
 $password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email dan password wajib diisi']);
    exit;
}

// Cari user berdasarkan email
 $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
 $stmt->execute([$email]);
 $user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Verifikasi password yang di-hash
    if (password_verify($password, $user['password'])) {
        // Jika cocok, kirim data user (tanpa password)
        unset($user['password']);
        echo json_encode(['status' => 'success', 'message' => 'Login berhasil', 'user' => $user]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email atau password salah']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email atau password salah']);
}
?>