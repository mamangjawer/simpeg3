<?php
header('Content-Type: application/json');
$db_host = 'localhost'; $db_user = 'root'; $db_pass = ''; $db_name = 'simpeg';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Koneksi gagal']));
}

if (empty($_POST['nama_lengkap']) || empty($_POST['email']) || empty($_POST['password'])) {
    die(json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']));
}

$nama_lengkap = $_POST['nama_lengkap'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nama_lengkap, $email, $password);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Akun berhasil ditambahkan.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan akun: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
?>