<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Fungsi Hapus Data Alamat
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $deleteQuery = "DELETE FROM lokasi WHERE lokasi_id = $delete_id";
    if ($conn->query($deleteQuery)) {
        echo "<script>alert('Alamat berhasil dihapus!'); window.location.href = 'alamat_admin.php';</script>";
    } else {
        echo "<p>Error saat menghapus data: " . $conn->error . "</p>";
    }
}

// Ambil data alamat
$lokasiQuery = "SELECT lokasi.*, users.username FROM lokasi 
                INNER JOIN users ON lokasi.lokasi_user = users.users_id";
$result = $conn->query($lokasiQuery);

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
    <title>Kelola Alamat</title>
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
    </style>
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
</head>
<body>
    <div class="container">
        <h2>Kelola Data Alamat</h2>
        <!-- Tabel Data Alamat -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengguna</th>
                    <th>Jalan</th>
                    <th>Desa</th>
                    <th>Kecamatan</th>
                    <th>Kabupaten</th>
                    <th>Kode Pos</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($lokasi = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $lokasi['lokasi_id']; ?></td>
                    <td><?php echo htmlspecialchars($lokasi['username']); ?></td>
                    <td><?php echo htmlspecialchars($lokasi['jalan']); ?></td>
                    <td><?php echo htmlspecialchars($lokasi['desa']); ?></td>
                    <td><?php echo htmlspecialchars($lokasi['kecamatan']); ?></td>
                    <td><?php echo htmlspecialchars($lokasi['kabupaten']); ?></td>
                    <td><?php echo htmlspecialchars($lokasi['kode_pos']); ?></td>
                    <td>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?delete_id=<?php echo $lokasi['lokasi_id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
