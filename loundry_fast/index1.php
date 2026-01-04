<?php
include("koneksi.php");

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Perawatan Pakaian - Laundry Fast</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav  id="navbar">
        <div class="navbar">
            <div class="logo"><a href=''>LaundryFast</a></div>
            <div class="navbar">
                <ul>
                    <li><a href="index1.php"><strong>HOME</strong></a></li>
                    <li><a href="kontak.php"><strong>KONTAK</strong></a></li>
                    <li><a href="layanan.php"><strong>LAYANAN</strong></a></li>
                    <li><a href="panduan.php"><strong>PANDUAN</strong></a></li>
                    <li><a href="profil.php"><strong>PROFIL</strong></a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <header>
        <h1>Fast Laundry</h1>
        <p><strong>Cepat dan Terpercaya untuk Kebutuhan Laundry Anda</strong></p>
    </header>

    <main>
        <section id="pengenalan">
                <img class="slides" src="uploads/laundry.png"/>
                <img class="slides" src="uploads/laundry1.jpeg"/>
                <img class="slides" src="uploads/laundry2.jpg" />
            <h2>Tentang Fast Laundry</h2>
            <p>Fast Laundry menawarkan layanan laundry berkualitas tinggi dengan harga yang terjangkau. Kami memberikan solusi cepat dan mudah untuk semua kebutuhan cucian Anda. 
                <br> Dengan layanan antar jemput gratis, kenyamanan Anda adalah prioritas kami.</p>
        </section>

        <section class="cta">
            <h2>Siap untuk Memulai?</h2 >
            <p>Lihat daftar layanan kami dan nikmati kemudahan mencuci tanpa repot.</p>
            <a href="layanan.php">Lihat Daftar Layanan</a>
        </section>
    </main>

    <span id="topBtn" onclick="topFunction()">
        <i class="fas fa-arrow-up"></i> Back to Top
    </span>

    <footer>
        <p>&copy; 2024 Fast Laundry. Semua Hak Dilindungi.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>