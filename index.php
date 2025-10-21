<?php
session_start();
if (isset($_SESSION['username'])) {
    // Jika sudah login, redirect berdasarkan level
    if ($_SESSION['level'] == 'Admin') {
        header('Location: Board.php');
    } else if ($_SESSION['level'] == 'Staff') {
        header('Location: BoardStaff.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-left: 10px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card" style="width: 400px;">
            <div class="card-body">
                <h3 class="card-title text-center">Login</h3>
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="btnLogin">
                        Login
                        <div class="loading" id="loading"></div>
                    </button>
                </form>
                <div id="alertContainer"></div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btnLogin = document.getElementById('btnLogin');
            const loading = document.getElementById('loading');
            const alertContainer = document.getElementById('alertContainer');
            
            // Tampilkan loading
            btnLogin.disabled = true;
            loading.style.display = 'inline-block';
            
            // Sembunyikan alert sebelumnya
            alertContainer.innerHTML = '';
            
            // Ambil data form
            const formData = new FormData(this);
            
            // Kirim data ke server
            fetch('api/Login/Login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Login berhasil, redirect berdasarkan level
                    if (data.level === 'Admin') {
                        window.location.href = 'Board.php';
                    } else if (data.level === 'Staff') {
                        window.location.href = 'BoardStaff.php';
                    }
                } else {
                    // Tampilkan alert error
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-danger mt-3';
                    alert.textContent = data.message;
                    alertContainer.appendChild(alert);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger mt-3';
                alert.textContent = 'Terjadi kesalahan saat login.';
                alertContainer.appendChild(alert);
            })
            .finally(() => {
                // Sembunyikan loading
                btnLogin.disabled = false;
                loading.style.display = 'none';
            });
        });
    </script>
</body>
</html>