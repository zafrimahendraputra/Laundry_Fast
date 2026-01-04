<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Ambil ID voucher dari URL
if (!isset($_GET['edit_id']) || empty($_GET['edit_id'])) {
    echo "<script>alert('ID voucher tidak ditemukan!'); window.location.href='voucher_admin.php';</script>";
    exit();
}

$voucherId = intval($_GET['edit_id']);

// Ambil data voucher berdasarkan ID
$voucherQuery = "SELECT * FROM voucher WHERE voucher_id = ?";
$stmt = $conn->prepare($voucherQuery);
$stmt->bind_param("i", $voucherId);
$stmt->execute();
$result = $stmt->get_result();
$voucher = $result->fetch_assoc();

if (!$voucher) {
    echo "<script>alert('Data voucher tidak ditemukan!'); window.location.href='voucher_admin.php';</script>";
    exit();
}

// Perbarui data voucher jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kodeVoucher = $_POST['kode_voucher'];
    $deskripsi = $_POST['deskripsi'];
    $diskon = $_POST['diskon'];
    $tanggalKadaluarsa = $_POST['tanggal_kadaluarsa'];

    $updateQuery = "UPDATE voucher SET kode_voucher = ?, deskripsi = ?, diskon = ?, tanggal_kadaluarsa = ? WHERE voucher_id = ?";
    $stmtUpdate = $conn->prepare($updateQuery);
    $stmtUpdate->bind_param("ssdsi", $kodeVoucher, $deskripsi, $diskon, $tanggalKadaluarsa, $voucherId);

    if ($stmtUpdate->execute()) {
        echo "<script>alert('Voucher berhasil diperbarui!'); window.location.href='voucher_admin.php';</script>";
    } else {
        echo "<p>Error saat memperbarui data: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Voucher</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        input, textarea, select, button {
            width: 98%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        form label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Voucher</h2>
        <form method="POST">
            <label for="kode_voucher">Kode Voucher</label>
            <input type="text" id="kode_voucher" name="kode_voucher" value="<?php echo htmlspecialchars($voucher['kode_voucher']); ?>" required>

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($voucher['deskripsi']); ?></textarea>

            <label for="diskon">Diskon (%)</label>
            <input type="number" id="diskon" name="diskon" step="0.01" value="<?php echo $voucher['diskon']; ?>" required>

            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
            <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="<?php echo $voucher['tanggal_kadaluarsa']; ?>" required>

            <button type="submit">Simpan Perubahan</button>
        </form>
        <a  href="voucher_admin.php">
            <button>Kembali</button>
        </a>
    </div>
</body>
</html>