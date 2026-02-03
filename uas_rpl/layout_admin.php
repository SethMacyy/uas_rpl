<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Proteksi Ganda: Harus Login DAN Harus Admin
if (!isset($_SESSION['nama']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_display = $_SESSION['nama']; 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Admin - RentalPro Surya Jaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-body: #020617;
            --accent-blue: #3b82f6;
            --glass-white: rgba(255, 255, 255, 0.03);
            --border-glass: rgba(255, 255, 255, 0.08);
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #fff;
            margin: 0;
            overflow-x: hidden;
        }

        /* Futuristic Sidebar */
        .sidebar {
            width: 280px;
            height: 95vh;
            position: fixed;
            top: 2.5vh;
            left: 20px;
            background: var(--glass-white);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--border-glass);
            border-radius: 35px;
            padding: 40px 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: 0.4s ease;
        }

        .admin-brand {
            font-weight: 800;
            font-size: 1.4rem;
            margin-bottom: 60px;
            letter-spacing: -1px;
            text-align: center;
        }

        .nav-admin-link {
            color: rgba(255, 255, 255, 0.4);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 16px 22px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 10px;
            transition: 0.4s;
        }

        .nav-admin-link i { font-size: 1.2rem; }

        .nav-admin-link:hover, .nav-admin-link.active {
            background-color: var(--accent-blue);
            color: #fff;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
            transform: translateX(5px);
        }

        /* Content Area */
        .main-content {
            margin-left: 330px;
            padding: 50px 40px;
            min-height: 100vh;
        }

        /* Top Bar Modern */
        .top-bar {
            background: var(--glass-white);
            border: 1px solid var(--border-glass);
            border-radius: 25px;
            padding: 15px 30px;
            margin-bottom: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-profile img {
            width: 45px;
            height: 45px;
            border-radius: 15px;
            border: 2px solid var(--accent-blue);
        }

        .logout-section {
            margin-top: auto;
            border-top: 1px solid var(--border-glass);
            padding-top: 20px;
        }

        .logout-btn {
            color: #ef4444 !important;
        }
        
        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1) !important;
            box-shadow: none !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-glass); border-radius: 10px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="admin-brand">
        <span class="text-primary"><i class="fas fa-atom me-2"></i>RENTAL</span>PRO
    </div>
    
    <nav class="flex-grow-1">
        <a href="dashboard_admin.php" class="nav-admin-link <?= $current_page == 'dashboard_admin.php' ? 'active' : '' ?>">
            <i class="fas fa-grid-2 me-3"></i> Dashboard
        </a>
        <a href="tambah_unit.php" class="nav-admin-link <?= $current_page == 'tambah_unit.php' ? 'active' : '' ?>">
            <i class="fas fa-car-burst me-3"></i> Fleet Control
        </a>
        <a href="laporan_admin.php" class="nav-admin-link <?= $current_page == 'laporan_admin.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-line me-3"></i> Statistics
        </a>
        <a href="index.php" class="nav-admin-link text-info">
            <i class="fas fa-external-link-alt me-3"></i> Live View
        </a>
    </nav>

    <div class="logout-section">
        <a href="logout.php" class="nav-admin-link logout-btn" onclick="return confirm('Terminate session?')">
            <i class="fas fa-power-off me-3"></i> Sign Out
        </a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <div>
            <h5 class="fw-800 mb-0">System Control.</h5>
            <small class="text-muted">Auth: <?= strtoupper($admin_display) ?> // 312410405</small>
        </div>
        <div class="admin-profile">
            <div class="text-end d-none d-md-block">
                <div class="fw-bold small"><?= $admin_display ?></div>
                <div class="text-primary small" style="font-size: 0.7rem;">LEVEL: ADMINISTRATOR</div>
            </div>
            <img src="https://ui-avatars.com/api/?name=<?= $admin_display ?>&background=3b82f6&color=fff&bold=true">
        </div>
    </div>