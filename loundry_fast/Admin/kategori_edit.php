<?php
include("../koneksi.php");

session_start();
if ($_SESSION['admin_email'] !== 'admin@gmail.com') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.');</script>";
    echo "<script>window.location.href='../login.php';</script>";
    exit();
}

// Ambil Data Kategori
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $editQuery = "SELECT * FROM kategori WHERE kategori_id = $edit_id";
    $result = $conn->query($editQuery);

    if ($result && $result->num_rows > 0) {
        $kategori = $result->fetch_assoc();
    } else {
        echo "<script>alert('Kategori tidak ditemukan!'); window.location.href = 'kategori_admin.php';</script>";
        exit;
    }
}

// Update Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = $conn->real_escape_string($_POST['nama_kategori']);
    $updateQuery = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE kategori_id = $edit_id";
    if ($conn->query($updateQuery)) {
        echo "<script>alert('Kategori berhasil diubah!'); window.location.href = 'kategori_admin.php';</script>";
    } else {
        echo "<p>Error saat mengubah kategori: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Layanan Laundry - Laundry Fast</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        form {
            margin-top: 20px;
        }
        input, button {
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
        <h2>Edit Kategori</h2>
        <form method="POST">
            <label for="nama_kategori">Nama Kategori:</label>
            <input type="text" name="nama_kategori" id="nama_kategori" value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>" required>
            <button type="submit">Simpan Perubahan</button>
        </form>
        <a href="kategori_admin.php">
            <button>Kembali</button>
        </a<>
    </div>
</body>
</html>
