<?php
include 'koneksi.php';

// Fungsi untuk mengambil data pengguna
function getUser($userId) {
    global $conn;
    $query = "SELECT * FROM users WHERE users_id = $userId";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mengambil jumlah koin
function getCoin($userId) {
    global $conn;
    $query = "SELECT jumlah_coin FROM coin WHERE coin_user = $userId";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['jumlah_coin'] : 0;
}

// Fungsi untuk memperbarui jumlah koin
function updateCoin($userId, $jumlah) {
    global $conn;

    // Cek apakah user memiliki data di tabel coin
    $checkQuery = "SELECT * FROM coin WHERE coin_user = $userId";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        // Update jumlah koin
        $query = "UPDATE coin SET jumlah_coin = jumlah_coin + $jumlah WHERE coin_user = $userId";
        if (!mysqli_query($conn, $query)) {
            die("Error saat memperbarui koin: " . mysqli_error($conn));
        }
    } else {
        // Jika data tidak ada, tambahkan data awal
        $query = "INSERT INTO coin (coin_user, jumlah_coin) VALUES ($userId, $jumlah)";
        if (!mysqli_query($conn, $query)) {
            die("Error saat menambahkan data koin: " . mysqli_error($conn));
        }
    }
}



// Fungsi untuk memperbarui jumlah koin dengan jumlah acak
function updateCoinWithRandom($userId) {
    global $conn;

    // Generate jumlah koin secara acak antara 1 dan 100
    $randomCoin = rand(1, 100);

    // Update jumlah koin di database
    $query = "UPDATE coin SET jumlah_coin = jumlah_coin + $randomCoin WHERE coin_user = $userId";
    mysqli_query($conn, $query);

    // Kembalikan jumlah koin yang ditambahkan (untuk notifikasi)
    return $randomCoin;
}


function updateLastCheckIn($userId) {
    global $conn;
    $now = time();

    // Ambil hari check-in terakhir
    $query = "SELECT check_in_day FROM users WHERE users_id = $userId";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $currentDay = $row['check_in_day'];

    // Perbarui ke hari berikutnya
    $nextDay = ($currentDay + 1) % 7; // Reset ke 0 setelah hari ke-6
    $query = "UPDATE users SET last_check_in = $now, check_in_day = $nextDay WHERE users_id = $userId";
    mysqli_query($conn, $query);
}


// Fungsi untuk memeriksa waktu cek-in
function canCheckIn($userId) {
    global $conn;
    $query = "SELECT last_check_in FROM users WHERE users_id = $userId";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    if ($row && isset($row['last_check_in'])) {
        $lastCheckIn = $row['last_check_in'];
        $timePassed = time() - $lastCheckIn;
        return $timePassed >= 86400; // 24 jam
    }
    return true; // Default true jika data tidak ditemukan
}
?>
