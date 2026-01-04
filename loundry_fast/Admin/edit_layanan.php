<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Ambil ID layanan dari URL
if (!isset($_GET['edit_id']) || empty($_GET['edit_id'])) {
    echo "<script>alert('ID layanan tidak ditemukan!'); window.location.href='layanan_admin.php';</script>";
    exit();
}

$layananId = intval($_GET['edit_id']);

// Ambil data layanan berdasarkan ID
$layananQuery = "SELECT * FROM layanan WHERE layanan_id = ?";
$stmt = $conn->prepare($layananQuery);
$stmt->bind_param("i", $layananId);
$stmt->execute();
$result = $stmt->get_result();
$layanan = $result->fetch_assoc();

if (!$layanan) {
    echo "<script>alert('Data layanan tidak ditemukan!'); window.location.href='layanan_admin.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola layanan</title>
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
        <h2>Edit Data Layanan</h2>

        <form method="POST" enctype="multipart/form-data" action="tambah_layanan.php">
            <input type="hidden" name="layanan_id" value="<?php echo $layanan['layanan_id']; ?>">

            <label for="kategori_layanan">Kategori Layanan</label>
            <input type="number" id="kategori_layanan" name="kategori_layanan" value="<?php echo $layanan['kategori_layanan']; ?>" required>

            <label for="nama_layanan">Nama Layanan</label>
            <input type="text" id="nama_layanan" name="nama_layanan" value="<?php echo $layanan['nama_layanan']; ?>" required>

            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="4" required><?php echo $layanan['keterangan']; ?></textarea>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" step="0.01" value="<?php echo $layanan['harga']; ?>" required>

            <label for="durasi_pencucian">Durasi Pencucian (Hari)</label>
            <input type="number" id="durasi_pencucian" name="durasi_pencucian" value="<?php echo $layanan['durasi_pencucian']; ?>" required>

            <label for="foto_layanan">Foto Layanan</label>
            <input type="file" id="foto_layanan" name="foto_layanan" accept="uploads/*">
            <p>Foto saat ini: <img src="../uploads/<?php echo $layanan['foto_layanan']; ?>" alt="Foto Layanan" width="50"></p>

            <button type="submit" name="submit_layanan">Simpan Perubahan</button>
        </form>
            <a  href="layanan_admin.php">
                <button>Kembali</button>
            </a>
    </div>
</body>
</html>
