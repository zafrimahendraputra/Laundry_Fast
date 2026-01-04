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
        <h1>Panduan Merawat Pakaian Anda</h1>
        <p>Tips mencuci, menjemur, dan merawat pakaian dengan benar.</p>
    </header>

    <section class="container">
        <div class="row mb-5">
            <div class="col-md-2 text-center">
                <img src="uploads/mencuci.jpg" alt="Panduan Mencuci" class="img-fluid rounded">
            </div>
            <div class="col-md-10">
                <h3>Panduan Mencuci</h3>
                <ul>
                    <li>Pisahkan pakaian berdasarkan warna agar tidak luntur.</li>
                    <li>Pilih deterjen yang sesuai dengan jenis pakaian.</li>
                    <li>Gunakan air dingin untuk bahan sensitif seperti wol atau sutra.</li>
                </ul>
            </div>
        </div>
    
        <div class="row mb-5">
            <div class="col-md-2 text-center">
                <img src="uploads/menjemur.jpg" alt="Panduan Menjemur" class="img-fluid rounded">
            </div>
            <div class="col-md-10">
                <h3>Panduan Menjemur</h3>
                <ul>
                    <li>Balik pakaian saat menjemur untuk menjaga warna.</li>
                    <li>Jemur pakaian berbahan berat seperti sweater di tempat datar agar tidak berubah bentuk.</li>
                </ul>
            </div>
        </div>
    
        <div class="row mb-5">
            <div class="col-md-2 text-center">
                <img src="uploads/merawat.jpg" alt="Panduan Merawat Pakaian Khusus" class="img-fluid rounded">
            </div>
            <div class="col-md-10">
                <h3>Panduan Merawat Pakaian Khusus</h3>
                <ul>
                    <li>Simpan pakaian formal dalam kantong khusus untuk melindunginya dari debu.</li>
                    <li>Cuci pakaian berbahan wol dan sutra dengan hati-hati.</li>
                </ul>
            </div>
        </div>
    
        <div class="row mb-5">
            <div class="col-md-2 text-center">
                <img src="uploads/noda.png" alt="Mengatasi Noda" class="img-fluid rounded">
            </div>
            <div class="col-md-10">
                <h3>Mengatasi Noda</h3>
                <ul>
                    <li>Noda Tinta: Gunakan alkohol sebelum mencuci.</li>
                    <li>Noda Minyak: Taburkan tepung sebelum dicuci.</li>
                </ul>
            </div>
        </div>
    </section>    
    

    <span id="topBtn" onclick="topFunction()">
        <i class="fas fa-arrow-up"></i> Back to Top
    </span>

    <footer>
        <button onclick="window.location.href='layanan.php'">Coba Layanan Kami</button>
        <br></br>
        <button onclick="window.location.href='kontak.php'">Hubungi Kami</button>
    </footer>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
</body>
</html>