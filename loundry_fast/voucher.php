<?php
include("koneksi.php");

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

// Ambil data voucher yang belum kedaluwarsa
$tanggalSekarang = date("Y-m-d");
$query = "SELECT * FROM voucher WHERE tanggal_kadaluarsa IS NULL OR tanggal_kadaluarsa >= ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $tanggalSekarang);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Voucher - Laundry Fast</title>
    <link rel="stylesheet" href="css/voucher.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #1e90ff;
        }
        .voucher-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .voucher-item {
            background-color: #e6f7ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            width: 300px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .voucher-item h3 {
            color: #1e90ff;
            margin: 0 0 10px;
        }
        .voucher-item p {
            margin: 5px 0;
        }
        .voucher-item .kadaluarsa {
            font-size: 14px;
            color: #ff4500;
        }
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #1e90ff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .back-button:hover {
            background-color: #63b8ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Voucher</h1>
        <div class="voucher-list">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="voucher-item">
                    <h3><?php echo htmlspecialchars($row['deskripsi']); ?></h3>
                    <p>kode voucher <?php echo htmlspecialchars($row['kode_voucher']); ?></p>
                    <p class="kadaluarsa">
                        Berlaku hingga: 
                        <?php echo $row['tanggal_kadaluarsa'] ? $row['tanggal_kadaluarsa'] : "Tanpa Kadaluarsa"; ?>
                    </p>
                </div>
            <?php } ?>
        </div>
        <a href="profil.php" class="back-button">Kembali ke Profil</a>
    </div>
</body>
</html>
