<?php
include 'config.php';
session_start();

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Cek apakah username sudah ada
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $error = "Username sudah terdaftar, coba yang lain!";
    } else {
        // Simpan ke database dengan role default 'user'
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'user')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Akun berhasil dibuat! Silakan login.'); window.location='login.php';</script>";
        } else {
            $error = "Gagal membuat akun.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - RentalPro Surya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0e7ff 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .register-card {
            border: none; background: #ffffff; border-radius: 40px;
            padding: 50px; width: 100%; max-width: 450px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }
        .form-control {
            padding: 16px 16px 16px 55px; border-radius: 20px;
            border: 2px solid #f1f5f9; background: #f8fafc; font-weight: 600;
        }
        .input-group-custom { position: relative; margin-bottom: 20px; }
        .input-group-custom i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .btn-register {
            background: #0f172a; color: white; border: none; border-radius: 20px;
            padding: 16px; font-weight: 700; width: 100%; transition: 0.4s;
        }
        .btn-register:hover { background: #2563eb; transform: translateY(-3px); }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-5">
        <h2 class="fw-800">Join Us.</h2>
        <p class="text-muted small">Buat akun untuk mulai menyewa armada.</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger border-0 small text-center rounded-4 mb-4"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group-custom">
            <input type="text" name="username" class="form-control" placeholder="Pilih Username" required>
            <i class="fas fa-user-plus"></i>
        </div>
        
        <div class="input-group-custom">
            <input type="password" name="password" class="form-control" placeholder="Buat Password" required>
            <i class="fas fa-lock"></i>
        </div>

        <button type="submit" name="register" class="btn btn-register">
            Daftar Sekarang <i class="fas fa-check-circle ms-2"></i>
        </button>
    </form>
    
    <div class="text-center mt-4">
        <p class="small text-muted">Sudah punya akun? <a href="login.php" class="text-primary fw-bold text-decoration-none">Login</a></p>
    </div>
</div>

</body>
</html>