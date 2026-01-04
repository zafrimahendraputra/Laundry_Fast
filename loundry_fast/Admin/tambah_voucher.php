<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Proses tambah atau edit voucher
if (isset($_POST['submit_voucher'])) {
    $voucherId = isset($_POST['voucher_id']) ? intval($_POST['voucher_id']) : 0;
    $kodeVoucher = trim($_POST['kode_voucher']);
    $deskripsi = trim($_POST['deskripsi']);
    $diskon = floatval($_POST['diskon']);
    $tanggalKadaluarsa = $_POST['tanggal_kadaluarsa'];

    // Validasi input
    if (!empty($kodeVoucher) && !empty($deskripsi) && !empty($diskon) && !empty($tanggalKadaluarsa)) {
        if ($voucherId > 0) {
            // Proses update
            $updateQuery = "UPDATE voucher SET kode_voucher = ?, deskripsi = ?, diskon = ?, tanggal_kadaluarsa = ? WHERE voucher_id = ?";
            $stmt = $conn->prepare($updateQuery);
            $stmt->bind_param("ssdsi", $kodeVoucher, $deskripsi, $diskon, $tanggalKadaluarsa, $voucherId);
            $stmt->execute();
            echo "<script>alert('Voucher berhasil diperbarui!'); window.location.href='voucher_admin.php';</script>";
        } else {
            // Proses insert
            $insertQuery = "INSERT INTO voucher (kode_voucher, deskripsi, diskon, tanggal_kadaluarsa) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param("ssds", $kodeVoucher, $deskripsi, $diskon, $tanggalKadaluarsa);
            $stmt->execute();
            echo "<script>alert('Voucher berhasil ditambahkan!'); window.location.href='voucher_admin.php';</script>";
        }
    } else {
        echo "<script>alert('Semua kolom wajib diisi!');</script>";
    }
}

// Ambil data voucher
$voucherQuery = "SELECT * FROM voucher";
$result = $conn->query($voucherQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Voucher</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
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
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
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
    </style>
</head>
<body>
    <div class="container">
        <H2>Tambah Voucher</H2>

        <!-- Form Tambah Voucher -->
        <form method="POST">
            <input type="hidden" name="voucher_id" value="<?php echo $_GET['edit_id'] ?? 0; ?>">

            <label for="kode_voucher">Kode Voucher</label>
            <input type="text" id="kode_voucher" name="kode_voucher" required>
            
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
            
            <label for="diskon">Diskon (%)</label>
            <input type="number" id="diskon" name="diskon" step="0.01" required>
            
            <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
            <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" required>

            <button type="submit" name="submit_voucher">Simpan</button>
        </form>

        <a href="voucher_admin.php">
            <button>Kembali</button>
        </a>
    </div>
</body>
</html>