<?php
include("koneksi.php");

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

// Ambil user ID dari session
$userId = $_SESSION['users_id'];

// Tambah atau update alamat
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jalan = $_POST['jalan'];
    $desa = $_POST['desa'];
    $kecamatan = $_POST['kecamatan'];
    $kabupaten = $_POST['kabupaten'];
    $kode_pos = $_POST['kode_pos'];
    
    // Cek apakah pengguna sudah memiliki alamat
    $cekQuery = "SELECT * FROM lokasi WHERE lokasi_user = ?";
    $cekStmt = $conn->prepare($cekQuery);
    $cekStmt->bind_param("i", $userId);
    $cekStmt->execute();
    $cekResult = $cekStmt->get_result();
    
    if ($cekResult->num_rows > 0) {
        // Update alamat
        $updateQuery = "UPDATE lokasi SET jalan = ?, desa = ?, kecamatan = ?, kabupaten = ?, kode_pos = ? WHERE lokasi_user = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ssssii", $jalan, $desa, $kecamatan, $kabupaten, $kode_pos, $userId);
        $updateStmt->execute();
    } else {
        // Tambah alamat baru
        $insertQuery = "INSERT INTO lokasi (lokasi_user, jalan, desa, kecamatan, kabupaten, kode_pos) VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("issssi", $userId, $jalan, $desa, $kecamatan, $kabupaten, $kode_pos);
        $insertStmt->execute();
    }
    
    echo "<script>alert('Alamat berhasil disimpan!'); window.location.href='alamat.php';</script>";
    exit();
}

// Ambil data alamat pengguna
$query = "SELECT * FROM lokasi WHERE lokasi_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$dataAlamat = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alamat - Laundry Fast</title>
    <link rel="stylesheet" href="css/alamat.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #1e90ff;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            width: 98%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #1e90ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #63b8ff;
        }
        .back-button {
            background-color: #1e90ff;
            text-decoration: none;
            color: white;
            padding: 9px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .back-button:hover {
            background-color: #63b8ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelola Alamat Anda</h1>
        <form method="POST">
            <label for="jalan">Jalan</label>
            <input type="text" id="jalan" name="jalan" value="<?php echo htmlspecialchars($dataAlamat['jalan'] ?? ''); ?>" required>
            
            <label for="desa">Desa</label>
            <input type="text" id="desa" name="desa" value="<?php echo htmlspecialchars($dataAlamat['desa'] ?? ''); ?>" required>
            
            <label for="kecamatan">Kecamatan</label>
            <input type="text" id="kecamatan" name="kecamatan" value="<?php echo htmlspecialchars($dataAlamat['kecamatan'] ?? ''); ?>" required>
            
            <label for="kabupaten">Kabupaten</label>
            <input type="text" id="kabupaten" name="kabupaten" value="<?php echo htmlspecialchars($dataAlamat['kabupaten'] ?? ''); ?>" required>
            
            <label for="kode_pos">Kode Pos</label>
            <input type="number" id="kode_pos" name="kode_pos" value="<?php echo htmlspecialchars($dataAlamat['kode_pos'] ?? ''); ?>" required>
            
            <button type="submit">Simpan Alamat</button>
            <a href="profil.php" class="back-button">Kembali ke Profil</a>
        </form>
    </div>
</body>
</html>
