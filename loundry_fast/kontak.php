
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
    <nav id="navbar">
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

    <div class="container">
        <h2>Kontak Kami</h2>

        <div class="contact-info">
            <div class="contact-item">
                <h1><img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Alamat"></h1>
                <p><strong>Alamat:</strong> Jl. Ketintang Madya No.75, Wonokromo, Kota Surabaya</p>
            </div>

            <div class="contact-item">
                <img src="https://cdn-icons-png.flaticon.com/512/724/724664.png" alt="Nomor Telepon">
                <p><strong>Nomor Telepon:</strong> <a href="tel:+62211234567">+62 856 7845 3891</a></p>
            </div>

            <div class="contact-item">
                <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png" alt="Email">
                <p><strong>Email:</strong> <a href="mailto:info@laundryfast.co.id">laundryfast@gmail.com</a></p>
            </div>
        </div>
    
        <main>
  <section>
    <div class="cta">
        <a href="index1.php">Kembali ke Beranda</a>
    </div>
</section>
</main>
        
<span id="topBtn" onclick="topFunction()">
    <i class="fas fa-arrow-up"></i> Back to Top
</span>
        <footer>
            <p>&copy; 2024 Laundry Fast. All Rights Reserved.</p>
        </footer>
    

    <script src="script.js"></script>

</body>
</html>