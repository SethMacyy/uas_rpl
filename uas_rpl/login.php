<?php
include 'config.php';
session_start();

// Proteksi: Jika sudah login, langsung arahkan ke dashboard yang sesuai
if (isset($_SESSION['nama'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query menggunakan kolom yang tersedia: id, username, password, role
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $data  = mysqli_fetch_assoc($query);

    if (mysqli_num_rows($query) > 0) {
        // Menggunakan username sebagai identitas nama di session
        $_SESSION['nama'] = $data['username']; 
        $_SESSION['role'] = $data['role']; 

        if ($_SESSION['role'] == 'admin') {
            header("Location: dashboard_admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Username atau password tidak sesuai.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RentalPro Surya Jaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --accent: #dbeafe;
            --text-dark: #0f172a;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0e7ff 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            border: none;
            background: #ffffff;
            border-radius: 40px;
            padding: 50px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .brand-icon {
            width: 60px; height: 60px; background: var(--primary);
            color: white; display: flex; align-items: center;
            justify-content: center; border-radius: 18px;
            font-size: 1.5rem; margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }

        .header-text h2 { font-weight: 800; letter-spacing: -1.5px; color: var(--text-dark); }

        .input-group-custom {
            position: relative; margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute; left: 20px; top: 50%;
            transform: translateY(-50%); color: #94a3b8;
            transition: 0.3s;
        }

        .form-control {
            padding: 16px 16px 16px 55px;
            border-radius: 20px; border: 2px solid #f1f5f9;
            background: #f8fafc; font-weight: 600;
            transition: 0.3s;
        }

        .form-control:focus {
            background: #fff; border-color: var(--primary);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.05);
            outline: none;
        }

        .form-control:focus + i { color: var(--primary); }

        .btn-login {
            background: var(--text-dark); color: white;
            border: none; border-radius: 20px;
            padding: 16px; font-weight: 700;
            width: 100%; transition: 0.4s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.2);
        }

        .footer-text {
            margin-top: 30px; font-size: 0.75rem;
            font-weight: 700; color: #cbd5e1;
            text-transform: uppercase; letter-spacing: 1px;
            text-align: center;
        }
        
        .create-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-icon">
        <i class="fas fa-car-side"></i>
    </div>
    
    <div class="header-text text-center mb-5">
        <h2>Sign In</h2>
        <p class="text-muted small">RentalPro Surya Putra Darma Jaya</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger border-0 small text-center rounded-4 mb-4" style="background: #fef2f2; color: #ef4444;">
            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group-custom">
            <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
            <i class="fas fa-user"></i>
        </div>
        
        <div class="input-group-custom">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <i class="fas fa-lock"></i>
        </div>

        <button type="submit" name="login" class="btn btn-login shadow-sm">
            Access System <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>
    
    <div class="text-center mt-4">
        <p class="small text-muted mb-0">Belum punya akun? 
            <a href="register.php" class="create-link">Create Account</a>
        </p>
    </div>

    <div class="footer-text">
        NIM: 312410405 // WEB DEV 2026
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>