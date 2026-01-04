<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Tambah atau Edit Layanan
if (isset($_POST['submit_layanan'])) {
    $layananId = isset($_POST['layanan_id']) ? intval($_POST['layanan_id']) : 0;
    $kategoriLayanan = intval($_POST['kategori_layanan']);
    $namaLayanan = trim($_POST['nama_layanan']);
    $keterangan = trim($_POST['keterangan']);
    $harga = floatval($_POST['harga']);
    $durasiPencucian = intval($_POST['durasi_pencucian']);

    // Validasi input untuk layanan
    if (!empty($namaLayanan) && !empty($keterangan) && !empty($harga) && !empty($durasiPencucian)) {
        
        // Proses upload foto layanan jika ada
        $fotoLayanan = $_FILES['foto_layanan']['name'];
        $targetDir = "../uploads/";
        $fileName = basename($fotoLayanan);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!empty($fotoLayanan) && in_array($fileType, $allowTypes)) {
            if (move_uploaded_file($_FILES['foto_layanan']['tmp_name'], $targetFilePath)) {
                // Jika ada foto, simpan foto_layanan
                $fotoLayananPath = $fileName;
            } else {
                echo "<script>alert('Gagal mengunggah foto layanan.');</script>";
                exit();
            }
        } else {
            // Jika tidak ada foto, biarkan foto_layanan kosong
            $fotoLayananPath = '';
        }

        if ($layananId > 0) {
            // Proses update layanan
            if (!empty($fotoLayananPath)) {
                // Jika ada foto layanan
                $updateQuery = "UPDATE layanan SET kategori_layanan = ?, nama_layanan = ?, keterangan = ?, harga = ?, durasi_pencucian = ?, foto_layanan = ? WHERE layanan_id = ?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("issdisi", $kategoriLayanan, $namaLayanan, $keterangan, $harga, $durasiPencucian, $fotoLayananPath, $layananId);
            } else {
                // Jika tidak ada foto layanan
                $updateQuery = "UPDATE layanan SET kategori_layanan = ?, nama_layanan = ?, keterangan = ?, harga = ?, durasi_pencucian = ? WHERE layanan_id = ?";
                $stmt = $conn->prepare($updateQuery);
                $stmt->bind_param("issdii", $kategoriLayanan, $namaLayanan, $keterangan, $harga, $durasiPencucian, $layananId);
            }
            $stmt->execute();
            echo "<script>alert('Layanan berhasil diperbarui!'); window.location.href='layanan_admin.php';</script>";
        } else {
            // Proses insert layanan baru
            if (!empty($fotoLayananPath)) {
                // Jika ada foto layanan
                $insertQuery = "INSERT INTO layanan (kategori_layanan, nama_layanan, keterangan, harga, durasi_pencucian, foto_layanan) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("issdis", $kategoriLayanan, $namaLayanan, $keterangan, $harga, $durasiPencucian, $fotoLayananPath);
            } else {
                // Jika tidak ada foto layanan
                $insertQuery = "INSERT INTO layanan (kategori_layanan, nama_layanan, keterangan, harga, durasi_pencucian) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("issdi", $kategoriLayanan, $namaLayanan, $keterangan, $harga, $durasiPencucian);
            }
            $stmt->execute();
            echo "<script>alert('Layanan berhasil ditambahkan!'); window.location.href='layanan_admin.php';</script>";
        }
    } else {
        echo "<script>alert('Semua kolom wajib diisi!');</script>";
    }
}

// Ambil data layanan
$layananQuery = "SELECT * FROM layanan";
$result = $conn->query($layananQuery);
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
        <H2>Kelola Data Layanan</H2>

        <!-- Form Tambah/Edit -->
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="layanan_id" value="<?php echo $_GET['edit_id'] ?? 0; ?>">
            
            <label for="kategori_layanan">Kategori Layanan</label>
            <input type="number" id="kategori_layanan" name="kategori_layanan" required>
            
            <label for="nama_layanan">Nama Layanan</label>
            <input type="text" id="nama_layanan" name="nama_layanan" required>
            
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="4" required></textarea>
            
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" step="0.01" required>
            
            <label for="durasi_pencucian">Durasi Pencucian (Hari)</label>
            <input type="number" id="durasi_pencucian" name="durasi_pencucian" required>
            
            <label for="foto_layanan">Foto Layanan</label>
            <input type="file" id="foto_layanan" name="foto_layanan" accept="uploads/*">

            <button type="submit" name="submit_layanan">Simpan</button>
        </form>
            <a  href="layanan_admin.php">
                <button>Kembali</button>
            </a>
    </div>
</body>
</html>
