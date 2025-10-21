<?php
// hash.php - Tool untuk generate password hash
// HAPUS FILE INI SETELAH DIGUNAKAN DI PRODUCTION!

echo "<h2>Password Hash Generator</h2>";

if ($_POST['password'] ?? '') {
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Password:</strong> " . htmlspecialchars($password) . "<br>";
    echo "<strong>Hash:</strong> " . $hashed_password . "<br>";
    echo "<strong>SQL Query:</strong><br>";
    echo "<code>INSERT INTO master_user (USERNAME, PASSWORD, USER_LEVEL) VALUES ('username', '" . $hashed_password . "', 'Admin');</code>";
    echo "</div>";
    
    // Verify the hash
    if (password_verify($password, $hashed_password)) {
        echo "<div style='color: green;'>✓ Hash verification: SUCCESS</div>";
    } else {
        echo "<div style='color: red;'>✗ Hash verification: FAILED</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { background: #f0f0f0; padding: 20px; border-radius: 5px; }
        input[type="password"] { padding: 8px; width: 300px; margin: 10px 0; }
        input[type="submit"] { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer; }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="warning">
        <strong>⚠️ PERINGATAN KEAMANAN:</strong><br>
        - File ini HANYA untuk development/testing<br>
        - HAPUS file ini setelah digunakan di production<br>
        - Jangan simpan password plaintext<br>
        - Gunakan hanya di lingkungan yang aman
    </div>
    
    <form method="POST">
        <h3>Generate Password Hash</h3>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Generate Hash">
    </form>
    
    <hr>
    
    <h3>Hash untuk Password Umum:</h3>
    <?php
    $common_passwords = [
        'admin123' => '$2y$10$YwzF2OaM3qjFg0vFYRjAsOImO.1Z6ztS1C9I7RLXY5LrdIhpJb7uG',
        'staff123' => '$2y$10$3dS7C3wOULR3yN3zC8YJ8OBRZ5mYg9ZfHk0I3s5S.Gq4fx2/1LL9O',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'password123' => '$2y$10$4aZ.CPSLwOYcH1d7wWZs.e.U.UjW7pPSJhYg.rOQkZkqTk6V5q7O2',
        'secret' => '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'
    ];
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr><th>Password</th><th>Hash</th></tr>";
    foreach ($common_passwords as $pass => $hash) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($pass) . "</td>";
        echo "<td><code style='font-size: 12px;'>" . $hash . "</code></td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>
</body>
</html>