<?php
session_start();
require_once '../db.php';

header('Content-Type: application/json');

// Debug info (hapus di production)
error_log("Login attempt: " . ($_POST['username'] ?? 'unknown'));

// Ambil data dari POST
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input
if (empty($username) || empty($password)) {
    error_log("Empty username or password");
    echo json_encode(['success' => false, 'message' => 'Username dan password harus diisi.']);
    exit;
}

// Query ke database dengan prepared statement
$sql = "SELECT * FROM master_user WHERE USERNAME = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error.']);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    error_log("User not found: $username");
    echo json_encode(['success' => false, 'message' => 'User tidak ditemukan.']);
    exit;
}

$user = $result->fetch_assoc();

// Debug password verification
error_log("Stored hash: " . $user['PASSWORD']);
error_log("Input password: " . $password);

// Verifikasi password
if (!password_verify($password, $user['PASSWORD'])) {
    error_log("Password verification failed for user: $username");
    echo json_encode(['success' => false, 'message' => 'Password salah.']);
    exit;
}

// Jika berhasil, update status user menjadi online
$update_sql = "UPDATE master_user SET USER_STATUS = 'online' WHERE ID_USER = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param("i", $user['ID_USER']);
$update_stmt->execute();

// Set session
$_SESSION['username'] = $user['USERNAME'];
$_SESSION['level'] = $user['USER_LEVEL'];

error_log("Login successful for user: $username, level: " . $user['USER_LEVEL']);

// Kirim response
echo json_encode([
    'success' => true,
    'level' => $user['USER_LEVEL'],
    'message' => 'Login berhasil.'
]);

$stmt->close();
$update_stmt->close();
$conn->close();
?>