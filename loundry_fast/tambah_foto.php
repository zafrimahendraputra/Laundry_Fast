<?php
include("koneksi.php");

session_start();
// Cek apakah users sudah login
if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Harap login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit();
}

$userId = $_SESSION['users_id']; // Ambil user_id dari sesi

// Proses perubahan username, email, atau foto profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Validasi username dan email tidak kosong
    if (!empty($username) && !empty($email)) {
        // Update username dan email
        $updateQuery = "UPDATE users SET username = ?, email = ? WHERE users_id = ?";
        $stmtUpdate = $conn->prepare($updateQuery);
        $stmtUpdate->bind_param("ssi", $username, $email, $userId);
        $stmtUpdate->execute();
        
        echo "<script>alert('Data profil berhasil diperbarui!'); window.location.href='profil.php';</script>";
    } else {
        echo "<script>alert('Username dan email tidak boleh kosong!');</script>";
    }
    
    // Proses unggah foto profil
    if (!empty($_FILES['foto_profil']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES['foto_profil']['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $allowTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $allowTypes)) {
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $targetFilePath)) {
                $updateFotoQuery = "UPDATE users SET foto_profil = ? WHERE users_id = ?";
                $stmtFotoUpdate = $conn->prepare($updateFotoQuery);
                $stmtFotoUpdate->bind_param("si", $fileName, $userId);
                $stmtFotoUpdate->execute();
                echo "<script>alert('Foto profil berhasil diperbarui!'); window.location.href='profil.php';</script>";
            } else {
                echo "<script>alert('Gagal mengunggah foto.');</script>";
            }
        } else {
            echo "<script>alert('Format file tidak valid. Hanya JPG, JPEG, PNG, dan GIF diperbolehkan.');</script>";
        }
    }
}

// Ambil data user
$queryUser = "SELECT email, username, foto_profil FROM users WHERE users_id = ?";
$stmtUser = $conn->prepare($queryUser);
$stmtUser->bind_param("i", $userId);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$dataUser = $resultUser->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Alamat dan Foto Profil</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f7ff;
            margin: 0;
            padding: 0;
            color: #333;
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
            color: #007bff;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="file"] {
            width: 98%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back-button {
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 9px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        img {
            max-width: 150px;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelola Profil Anda</h1>
        <form method="POST" enctype="multipart/form-data">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($dataUser['email'] ?? ''); ?>">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($dataUser['username'] ?? ''); ?>">

            <label for="foto_profil">Foto Profil</label>
            <input type="file" id="foto_profil" name="foto_profil" accept="uploads/*">
            
            <?php if (!empty($dataUser['foto_profil'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($dataUser['foto_profil']); ?>" alt="Foto Profil">
            <?php endif; ?>

            <button type="submit">Simpan</button>
            <a href="profil.php" class="back-button">Kembali ke Profil</a>
        </form>
    </div>
</body>
</html>
