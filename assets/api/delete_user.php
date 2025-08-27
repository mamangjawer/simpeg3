<?php
header('Content-Type: application/json');
$db_host = 'localhost'; $db_user = 'root'; $db_pass = ''; $db_name = 'simpeg';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

$user_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($user_id <= 0) {
    die(json_encode(['success' => false, 'message' => 'ID User tidak valid.']));
}

$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Akun berhasil dihapus.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus akun.']);
}
$stmt->close();
$conn->close();
?>