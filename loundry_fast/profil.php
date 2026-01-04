<?php
include("koneksi.php");

session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

$userId = $_SESSION['users_id']; // Ambil user_id dari sesi

// Ambil detail user dari tabel `users`
$query = "SELECT username, foto_profil FROM users WHERE users_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Periksa apakah data ditemukan
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "<script>alert('Data pengguna tidak ditemukan!'); window.location.href='login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="css/profile.css">
</head>
<body>
    <div class="profile-container">
        <div class="kembali">
            <a href="index1.php" class="icon_kembali">
                <i class="fa-solid fa-backward"></i>
            </a> 
        </div>
        <div class="profile-header">
            <!-- Tampilkan Foto Profil -->
            <a href="tambah_foto.php">
                <img class="profile-pic" 
                    src="<?php echo !empty($user['foto_profil']) ? 'uploads/' . htmlspecialchars($user['foto_profil']) : 'uploads/default-profile.png'; ?>"
                    alt="Foto Profil">
            </a>
            <!-- Tampilkan Username -->
            <h2 class="profile-name"><?php echo htmlspecialchars($user['username']); ?></h2>
        </div>

        <div class="profile-menu">
            <a href="alamat.php" class="menu-item">
                <i class="fas fa-map-marker-alt"></i> Alamat
            </a>
            <a href="riwayat_pesanan.php" class="menu-item">
                <i class="fas fa-shopping-bag"></i> Riwayat Pesanan
            </a>
            <a href="voucher.php" class="menu-item">
                <i class="fas fa-ticket-alt"></i> Voucer
            </a>
            <a href="coin.php" class="menu-item">
                <i class="fas fa-coins"></i> Koin
            </a>
            <a href="logout.php" class="menu-item logout">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </a>
        </div>
    </div>
</body>
</html>
