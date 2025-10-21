<?php
session_start();
require_once '../db.php';

// Cek jika user sedang login, update status jadi offline
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    
    // Update status user menjadi offline
    $sql = "UPDATE master_user SET USER_STATUS = 'offline' WHERE USERNAME = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->close();
}

// Hapus semua data session
$_SESSION = array();

// Hapus session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: ../../index.php');
exit;
?>