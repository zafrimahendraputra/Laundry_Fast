<?php
include("../koneksi.php");
session_start();

if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    
    // Ambil data pesanan
    $query = "SELECT riwayat_pesanan.*, `order`.order_id 
              FROM riwayat_pesanan
              RIGHT JOIN `order` ON riwayat_pesanan.order_detail = `order`.order_id
              WHERE `order`.order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    
    if (!$order) {
        echo "<script>alert('Pesanan tidak ditemukan!');</script>";
        echo "<script>window.location.href='order_admin.php';</script>";
        exit();
    }
}

if (isset($_POST['update_status'])) {
    $status_pesanan = $_POST['status_pesanan'];
    $tanggal_selesai = $status_pesanan === 'Selesai' ? date('Y-m-d') : NULL;

    // Periksa apakah data sudah ada di tabel riwayat_pesanan
    $checkQuery = "SELECT * FROM riwayat_pesanan WHERE order_detail = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $order_id);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();

    if ($resultCheck->num_rows > 0) {
        // Data sudah ada, lakukan UPDATE
        $query = "UPDATE riwayat_pesanan 
                  SET status_pesanan = ?, tanggal_selesai = ?
                  WHERE order_detail = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $status_pesanan, $tanggal_selesai, $order_id);
    } else {
        // Data belum ada, lakukan INSERT
        $query = "INSERT INTO riwayat_pesanan (order_detail, status_pesanan, tanggal_selesai)
                  VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iss", $order_id, $status_pesanan, $tanggal_selesai);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Status pesanan berhasil diperbarui!');</script>";
        echo "<script>window.location.href='order_admin.php';</script>";
        exit();
    } else {
        echo "<p>Error saat memperbarui status: " . $conn->error . "</p>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Status Pesanan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Ubah Status Pesanan</h2>
        <form method="POST">
            <div class="form-group">
                <label for="order_id">ID Pesanan</label>
                <input type="text" id="order_id" class="form-control" value="<?php echo $order['order_id']; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="status_pesanan">Status Pesanan</label>
                <select name="status_pesanan" id="status_pesanan" class="form-control" required>
                    <option value="Diproses" <?php echo ($order['status_pesanan'] === 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Selesai" <?php echo ($order['status_pesanan'] === 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                    <option value="Batal" <?php echo ($order['status_pesanan'] === 'Batal') ? 'selected' : ''; ?>>Batal</option>
                </select>
            </div>
            <button type="submit" name="update_status" class="btn btn-primary">Simpan Perubahan</button>
            <a href="order_admin.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>