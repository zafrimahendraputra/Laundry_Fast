<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Fungsi Hapus Data
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $deleteQuery = "DELETE FROM users WHERE users_id = $delete_id";
    if ($conn->query($deleteQuery)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href = 'user_admin.php';</script>";
    } else {
        echo "<p>Error saat menghapus data: " . $conn->error . "</p>";
    }
}

// Ambil data pengguna
$userQuery = "SELECT * FROM users";
$result = $conn->query($userQuery);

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
    <title>Kelola Pengguna</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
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
        <h2>Kelola Data Pengguna</h2>
        <!-- Tabel Data Pengguna -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Foto Profil</th>
                    <th>Last Check-In</th>
                    <th>Check-In Day</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['users_id']; ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($user['foto_profil']); ?>" alt="Foto Profil" width="50">
                    </td>
                    <td><?php echo $user['last_check_in'] ? date('Y-m-d H:i:s', $user['last_check_in']) : '-'; ?></td>
                    <td><?php echo $user['check_in_day']; ?></td>
                    <td>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?delete_id=<?php echo $user['users_id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
