<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Ambil data layanan
$layananQuery = "SELECT * FROM layanan";
$result = $conn->query($layananQuery);

// Periksa apakah query berhasil
if ($result === false) {
    echo "<p>Error saat mengambil data: " . $conn->error . "</p>";
    exit;
}

// Hapus Layanan
if (isset($_GET['delete_id']) && isset($_GET['token'])) {
    $layananId = intval($_GET['delete_id']);
    $token = $_GET['token'];

    // Validasi token
    $checkQuery = "SELECT * FROM layanan WHERE layanan_id = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $layananId);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $generatedToken = md5('delete' . $layananId . 'secure_token');
        if ($token === $generatedToken) {
            $deleteQuery = "DELETE FROM layanan WHERE layanan_id = ?";
            $stmt = $conn->prepare($deleteQuery);
            $stmt->bind_param("i", $layananId);
            if ($stmt->execute()) {
                echo "<script>alert('Layanan berhasil dihapus!'); window.location.href='layanan_admin.php';</script>";
            } else {
                echo "<p>Error saat menghapus data: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>Token tidak valid. Penghapusan tidak dilakukan.</p>";
        }
    } else {
        echo "<p>Data layanan tidak ditemukan.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola layanan</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <nav  id="navbar">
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
    <style>
        button {
            font-size: 16px;
            font-weight: bold;
            width: 150px;
            border-radius: 10px;
        }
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Kelola Data Layanan</h2>
        <a  href="tambah_layanan.php">
            <button>Tambah Layanan</button>
        </a>
        <!-- Tabel Data Layanan -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($layanan = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $layanan['layanan_id']; ?></td>
                    <td><?php echo $layanan['kategori_layanan']; ?></td>
                    <td><?php echo $layanan['nama_layanan']; ?></td>
                    <td><?php echo $layanan['keterangan']; ?></td>
                    <td><?php echo $layanan['harga']; ?></td>
                    <td><?php echo $layanan['durasi_pencucian']; ?> Hari</td>
                    <td><img src="../uploads/<?php echo htmlspecialchars($layanan['foto_layanan']); ?>" alt="Foto Layanan" width="100"></td>
                    <td>
                        <a href="edit_layanan.php?edit_id=<?php echo $layanan['layanan_id']; ?>">Edit</a> | 
                        <a href="layanan_admin.php?delete_id=<?php echo $layanan['layanan_id']; ?>&token=<?php echo md5('delete' . $layanan['layanan_id'] . 'secure_token'); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
