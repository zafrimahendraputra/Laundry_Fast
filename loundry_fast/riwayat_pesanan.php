<?php
include("koneksi.php");

session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

$userId = $_SESSION['users_id']; // Ambil user_id dari sesi

// Ambil riwayat pesanan pengguna
$query = "SELECT o.order_id, l.nama_layanan, o.total_harga, r.status_pesanan, r.tanggal_selesai 
          FROM `order` o
          JOIN layanan l ON o.layanan_order = l.layanan_id
          JOIN riwayat_pesanan r ON o.order_id = r.order_detail
          WHERE o.user_order = ?
          ORDER BY o.order_tanggal DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Laundry Fast</title>
    <link rel="stylesheet" href="css/riwayat_pesanan.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #1e90ff;
            margin: 20px 0;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #1e90ff;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .back-button {
            display: inline-block;
            margin: 10px 0;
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
        <h1>Riwayat Pesanan Anda</h1>
        <table>
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Layanan</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0) { ?>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_layanan']); ?></td>
                            <td>Rp<?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['status_pesanan']; ?></td>
                            <td><?php echo $row['tanggal_selesai'] ? $row['tanggal_selesai'] : '-'; ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Tidak ada riwayat pesanan.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="profil.php" class="back-button">Kembali ke Profil</a>
    </div>
</body>
</html>
