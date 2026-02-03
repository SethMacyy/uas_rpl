<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surya Jaya Rental | 312410405</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
            --light: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light);
        }

        .navbar {
            background: #fff !important;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -1px;
        }

        .nav-link {
            font-weight: 700;
            color: var(--dark) !important;
            margin: 0 5px;
            font-size: 0.95rem;
        }

        /* TOMBOL PROFILE YANG SUDAH DIPERBAIKI */
        .profile-btn {
            background: #f1f5f9;
            padding: 5px 15px 5px 5px; /* Spasi pas buat foto bulat */
            border-radius: 50px;
            text-decoration: none !important;
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
        }

        .profile-btn:hover {
            border-color: var(--primary);
            background: #fff;
        }

        /* Wadah Foto Profil Bulat */
        .nav-profile-img {
            width: 35px;
            height: 35px;
            background: var(--primary);
            border-radius: 50%; /* Bulat Sempurna */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-right: 10px;
        }

        .nav-profile-img img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Foto tidak gepeng */
        }

        .nav-profile-img i {
            color: white;
            font-size: 0.9rem;
        }

        .profile-btn span {
            color: var(--dark);
            font-weight: 800;
            font-size: 0.9rem;
        }

        .logout-btn {
            color: #ef4444;
            padding: 8px;
            transition: 0.3s;
        }
        
        .logout-btn:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            SURYA<span class="text-primary">JAYA.</span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pengembalian.php">Pengembalian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="laporan.php">Riwayat</a>
                </li>
                
                <li class="nav-item ms-lg-3">
                    <a href="profile.php" class="profile-btn shadow-sm">
                        <div class="nav-profile-img">
                            <?php 
                            // Lokasi file foto kamu (Simpan di folder img/)
                            $foto_user = "img/surya.jpg"; 
                            if (file_exists($foto_user)) {
                                echo '<img src="'.$foto_user.'?t='.time().'" alt="Profile">';
                            } else {
                                // Jika foto tidak ada, tampilkan ikon default
                                echo '<i class="fas fa-user"></i>';
                            }
                            ?>
                        </div>
                        <span><?= $_SESSION['nama'] ?></span>
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <a href="logout.php" class="logout-btn" onclick="return confirm('Keluar dari aplikasi?')">
                        <i class="fas fa-power-off"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="main-content">