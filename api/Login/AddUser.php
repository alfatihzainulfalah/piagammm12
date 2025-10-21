<?php
session_start();
require_once '../db.php';

header('Content-Type: application/json');

// Cek apakah user adalah Admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'Admin') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Hanya Admin yang bisa menambah user.']);
    exit;
}

// Ambil data dari POST
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$user_level = $_POST['user_level'] ?? '';

// Validasi input
if (empty($username) || empty($password) || empty($confirm_password) || empty($user_level)) {
    echo json_encode(['success' => false, 'message' => 'Semua field harus diisi.']);
    exit;
}

if (strlen($username) < 3) {
    echo json_encode(['success' => false, 'message' => 'Username minimal 3 karakter.']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
    exit;
}

if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Password dan konfirmasi password tidak sama.']);
    exit;
}

if (!in_array($user_level, ['Admin', 'Staff'])) {
    echo json_encode(['success' => false, 'message' => 'Level user tidak valid.']);
    exit;
}

// Cek apakah username sudah ada
$check_sql = "SELECT ID_USER FROM master_user WHERE USERNAME = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("s", $username);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Username sudah digunakan. Silakan pilih username lain.']);
    $check_stmt->close();
    exit;
}
$check_stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user baru
$insert_sql = "INSERT INTO master_user (USERNAME, PASSWORD, USER_LEVEL, USER_STATUS) VALUES (?, ?, ?, 'offline')";
$insert_stmt = $conn->prepare($insert_sql);
$insert_stmt->bind_param("sss", $username, $hashed_password, $user_level);

if ($insert_stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'User berhasil ditambahkan!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menambahkan user. Error: ' . $conn->error
    ]);
}

$insert_stmt->close();
$conn->close();
?>