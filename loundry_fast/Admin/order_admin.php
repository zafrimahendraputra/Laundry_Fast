<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Ambil data order dan status dari riwayat_pesanan
$orderQuery = "SELECT `order`.*, users.username, layanan.nama_layanan, kategori.nama_kategori, 
                riwayat_pesanan.status_pesanan, riwayat_pesanan.tanggal_selesai
                FROM `order`
                INNER JOIN users ON `order`.user_order = users.users_id
                INNER JOIN layanan ON `order`.layanan_order = layanan.layanan_id
                INNER JOIN kategori ON `order`.kategori_order = kategori.kategori_id
                LEFT JOIN riwayat_pesanan ON `order`.order_id = riwayat_pesanan.order_detail";
$result = $conn->query($orderQuery);

// Periksa apakah query berhasil
if ($result === false) {
    echo "<p>Error saat mengambil data: " . $conn->error . "</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Order</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .status-diproses {
            color: orange;
        }
        .status-selesai {
            color: green;
        }
        .status-batal {
            color: red;
        }
    </style>
    <nav id="navbar">
        <div class="navbar">
            <div class="logo"><a href=''>LaundryFast</a></div>
            <div class="navbar">
                <ul>
                    <li><a href="index.php"><strong>HOME</strong></a></li>
                    <li><a href="user_admin.php"><strong>USER</strong></a></li>
                    <li><a href="layanan_admin.php"><strong>LAYANAN</strong></a></li>
                    <li><a href="kategori_admin.php"><strong>KATEGORI</strong></a></li>
                    <li><a href="voucher_admin.php"><strong>VOUCHER</strong></a></li>
                    <li><a href="order_admin.php"><strong>ORDER</strong></a></li>
                    <li><a href="alamat_admin.php"><strong>ALAMAT</strong></a></li>
                </ul>
            </div>
        </div>
    </nav>
</head>
<body>
    <div class="container">
        <h2>Kelola Data Order</h2>
        <!-- Tabel Data Order -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengguna</th>
                    <th>Layanan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $order['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                    <td><?php echo htmlspecialchars($order['nama_layanan']); ?></td>
                    <td><?php echo htmlspecialchars($order['nama_kategori']); ?></td>
                    <td><?php echo htmlspecialchars($order['order_tanggal']); ?></td>
                    <td><?php echo htmlspecialchars($order['jumlah']); ?></td>
                    <td><?php echo htmlspecialchars($order['total_harga']); ?></td>
                    <td>
                    <?php 
                        echo htmlspecialchars($order['status_pesanan']); 
                        if ($order['status_pesanan'] !== 'Selesai') {
                            echo " | <a href='order_edit.php?order_id={$order['order_id']}'>Ubah Status</a>";
                        }
                    ?>
                    </td>
                    <td><?php echo $order['tanggal_selesai'] ?: '-'; ?></td>

                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>