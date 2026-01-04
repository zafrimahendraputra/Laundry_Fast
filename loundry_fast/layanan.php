<?php
include("koneksi.php");

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}
$query = "SELECT * FROM layanan";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Layanan Laundry - Laundry Fast</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav id="navbar">
        <div class="navbar">
            <div class="logo"><a>LaundryFast</a></div>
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
        <h1>Pilihan Layanan Laundry dari Laundry Fast</h1>
        <p>Pilih layanan laundry sesuai kebutuhan Anda</p>
    </header>

    <section>
        <div class="container">
            <div class="row">
                <?php while ($layanan = $result->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                        <div class="col-auto d-none d-lg-block">
                            <img src="uploads/<?php echo htmlspecialchars($layanan['foto_layanan']); ?>" alt="Foto Layanan" width="250" height="300">
                        </div>
                        <div class="col p-4 d-flex flex-column position-static">
                            <div class="card-body">
                                <h3 class="card-title"><?php echo htmlspecialchars($layanan['nama_layanan']); ?></h3>
                                <p class="card-text"><?php echo htmlspecialchars($layanan['keterangan']); ?></p>
                                <p><strong>Harga:</strong> Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?></p>
                                <p><strong>Durasi Pencucian:</strong> <?php echo htmlspecialchars($layanan['durasi_pencucian']); ?> Hari</p>
                                <a href="order.php?layanan_id=<?php echo htmlspecialchars($layanan['layanan_id']); ?>" class="btn btn-primary">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <span id="topBtn" onclick="topFunction()">
        <i class="fas fa-arrow-up"></i> Back to Top
    </span>
    <footer>
        <p>&copy; 2024 Laundry Fast. All Rights Reserved.</p>
    </footer>    

    <script src="script.js"></script>
    
</body>
</html>