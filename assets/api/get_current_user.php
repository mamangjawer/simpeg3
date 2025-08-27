<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo json_encode([
        'success' => true,
        'nama' => $_SESSION['user_nama'] ?? 'Pengguna',
        'email' => $_SESSION['user_email'] ?? 'Tidak ada email'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Tidak ada sesi login.']);
}
?>