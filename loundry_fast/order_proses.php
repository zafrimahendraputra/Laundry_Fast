<?php
include("koneksi.php");
session_start();

// Pastikan semua data tersedia
if (isset($_POST['checkout'])) {
    $layanan_id = intval($_POST['layanan_id']);
    $user_id = intval($_POST['user_id']);
    $lokasi = $_POST['lokasi'];
    $voucher = $_POST['voucher'];
    $use_coins = intval($_POST['use_coins']);
    $payment = $_POST['payment'];
    $total_harga = floatval($_POST['total_harga']);
    
    // Validasi input
    if ($layanan_id === 0 || $user_id === 0 || $total_harga <= 0) {
        echo "<script>alert('Data tidak valid!'); window.location.href='order.php?layanan_id=$layanan_id';</script>";
        exit();
    }

    // Mulai transaksi database
    $conn->begin_transaction();

    try {
        // 1. Masukkan pesanan ke tabel `order`
        $query = "INSERT INTO `order` (user_order, layanan_order, kategori_order, order_tanggal, jumlah, total_harga) 
                  VALUES (?, ?, ?, CURDATE(), 1, ?)";
        $stmt = $conn->prepare($query);
        $kategori_order = 1; // Ganti sesuai kategori layanan
        $stmt->bind_param("iiid", $user_id, $layanan_id, $kategori_order, $total_harga);
        $stmt->execute();
        $order_id = $conn->insert_id;

        // 2. Masukkan data ke tabel `riwayat_pesanan`
        $query = "INSERT INTO riwayat_pesanan (order_detail, status_pesanan, tanggal_selesai) 
                  VALUES (?, 'Diproses', NULL)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        // 3. Jika koin digunakan, kurangi dari saldo user
        if ($use_coins > 0) {
            $query = "UPDATE coin SET jumlah_coin = jumlah_coin - ? WHERE coin_user = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $use_coins, $user_id);
            $stmt->execute();
        }

        // Selesaikan transaksi
        $conn->commit();

        // Arahkan ke halaman riwayat pesanan
        echo "<script>alert('Pesanan berhasil dibuat!'); window.location.href='riwayat_pesanan.php';</script>";
    } catch (Exception $e) {
        // Rollback jika terjadi kesalahan
        $conn->rollback();
        echo "<script>alert('Terjadi kesalahan: {$e->getMessage()}'); window.location.href='order.php?layanan_id=$layanan_id';</script>";
    }
} else {
    echo "<script>alert('Akses tidak valid!'); window.location.href='layanan.php';</script>";
}
