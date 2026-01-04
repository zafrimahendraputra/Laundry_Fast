<?php
include 'coin_controller.php';

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

// Ambil data user
$userId = $_SESSION['users_id'];
$user = getUser($userId);
$jumlahCoin = getCoin($userId);

// Proses Check-In
if (isset($_POST['check_in'])) {
    if (canCheckIn($userId)) {
        $reward = 25; // Tetapkan nilai tetap 35
        updateCoin($userId, $reward); // Tambahkan 35 koin
        echo "<script>alert('Cek-in berhasil! Anda mendapatkan $reward koin'); window.location.href='coin.php';</script>";
        updateLastCheckIn($userId); // Update data hari terakhir check-in
        exit();
    } else {
        echo "<script>alert('Anda hanya bisa check-in setiap 24 jam'); window.location.href='coin.php';</script>";
    }
}

// Ambil urutan hari check-in terakhir
$query = "SELECT check_in_day FROM users WHERE users_id = $userId";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$currentDay = $row ? $row['check_in_day'] : 0;


// Proses Bermain Game
if (isset($_POST['play_game'])) {
    // Tambahkan koin secara acak ke pengguna
    $randomCoin = updateCoinWithRandom($userId);
    header("Location: https://www.friv.com"); // Redirect ke Friv
    exit();
}
// Tangkap notifikasi jika pengguna kembali
if (isset($_GET['reward'])) {
    $rewardCoin = intval($_GET['reward']);
    echo "<script>alert('Selamat! Anda mendapatkan $rewardCoin koin.');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koin Saya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/coin.css">
</head>
<body>
    <div class="coin-container">
        <div class="kembali">
            <a href="profil.php" class="icon_kembali">
                <i class="fa-solid fa-backward"></i>
            </a> 
        </div>
        <div class="header">
            <h1>Koin Saya</h1>
        </div>
        <div class="coin-balance">
            <h2><?php echo $jumlahCoin; ?></h2>
            <p>Koin Anda saat ini</p>
        </div>
        <div class="check-in">
        <h3>Koin Cek-In</h3>
        <div class="days">
        <?php
        $checkInReward = [25, 25, 25, 25, 25, 25, 25000];
        for ($i = 0; $i < count($checkInReward); $i++) {
            // Tambahkan kelas "active" untuk hari yang sudah dilewati
            $class = $i < $currentDay ? 'day active' : 'day';
            if ($i == 6) {
                $class .= ' bonus'; // Tambahkan kelas bonus untuk hari ke-7
            }
            echo "<div class=\"$class\">+" . ($checkInReward[$i] < 1000 ? $checkInReward[$i] : 'Maks +25RB') . "</div>";
        }
        ?>
        </div>
        <form method="post">
            <button name="check_in" class="check-in-button">Cek-in untuk dapat koin</button>
        </form>
        </div>
        <div class="extra-coins">
            <h3>Dapatkan Koin Tambahan</h3>
            <p>Hingga 100 koin dengan bermain game</p>
            <form method="post">
                <button name="play_game" class="play-game-button">Bermain Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>
