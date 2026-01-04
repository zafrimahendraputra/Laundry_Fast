<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}
// Ambil data voucher
$voucherQuery = "SELECT * FROM voucher";
$result = $conn->query($voucherQuery);

// Periksa apakah query berhasil
if ($result === false) {
    echo "<p>Error saat mengambil data: " . $conn->error . "</p>";
    exit;
}

// Hapus Voucher
if (isset($_GET['delete_id']) && isset($_GET['token'])) {
    $voucherId = intval($_GET['delete_id']);
    $token = $_GET['token'];

    // Validasi token
    $checkQuery = "SELECT * FROM voucher WHERE voucher_id = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $voucherId);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        $generatedToken = md5('delete' . $voucherId . 'secure_token');
        if ($token === $generatedToken) {
            $deleteQuery = "DELETE FROM voucher WHERE voucher_id = ?";
            $stmt = $conn->prepare($deleteQuery);
            $stmt->bind_param("i", $voucherId);
            if ($stmt->execute()) {
                echo "<script>alert('Voucher berhasil dihapus!'); window.location.href='voucher_admin.php';</script>";
            } else {
                echo "<p>Error saat menghapus data: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>Token tidak valid. Penghapusan tidak dilakukan.</p>";
        }
    } else {
        echo "<p>Data voucher tidak ditemukan.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Voucher</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
    <div class="container">
        <h2>Kelola Data Voucher</h2>
        <a href="tambah_voucher.php">
            <button>Tambah Voucher</button>
        </a>
        <!-- Tabel Data Voucher -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode Voucher</th>
                    <th>Deskripsi</th>
                    <th>Diskon (%)</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($voucher = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $voucher['voucher_id']; ?></td>
                    <td><?php echo $voucher['kode_voucher']; ?></td>
                    <td><?php echo $voucher['deskripsi']; ?></td>
                    <td><?php echo $voucher['diskon']; ?>%</td>
                    <td><?php echo $voucher['tanggal_kadaluarsa'] ?: "Tanpa Kadaluarsa"; ?></td>
                    <td>
                        <a href="edit_voucher.php?edit_id=<?php echo $voucher['voucher_id']; ?>">Edit</a> | 
                        <a href="voucher_admin.php?delete_id=<?php echo $voucher['voucher_id']; ?>&token=<?php echo md5('delete' . $voucher['voucher_id'] . 'secure_token'); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus voucher ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>