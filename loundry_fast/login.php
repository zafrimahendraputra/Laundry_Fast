<?php
session_start();
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input dari form login
    $input = trim($_POST["email"]); // Input bisa berupa email atau username
    $password = trim($_POST["password"]);

    // Validasi apakah input adalah email atau username
    if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
        // Login menggunakan email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    } else {
        // Login menggunakan username
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    }

    // Bind parameter ke query
    $stmt->bind_param("s", $input);
    $stmt->execute();
    $result = $stmt->get_result();

    // Cek apakah user ditemukan
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password_from_db = $row["password"];

        // Verifikasi password
        if (password_verify($password, $hashed_password_from_db)) {
            if ($input === "admin@gmail.com") {
                // Login sebagai admin
                $_SESSION['admin_id'] = $row['users_id']; // Simpan ID admin ke session
                $_SESSION['admin_email'] = $row['email']; // Simpan email admin ke session
                echo "<script>alert('Login sebagai admin berhasil!');</script>";
                echo "<script>window.location.href='Admin/index.php';</script>";
                exit();
            } else {
                // Login sebagai user biasa
                $_SESSION['users_id'] = $row['users_id']; // Simpan ID user ke session
                $_SESSION['username'] = $row['username']; // Simpan username ke session
                echo "<script>alert('Login berhasil!');</script>";
                echo "<script>window.location.href='index1.php';</script>";
                exit();
            }
        } else {
            // Password salah
            echo "<script>alert('Password yang Anda masukkan salah.');</script>";
        }
    } else {
        // User tidak ditemukan
        echo "<script>alert('Login gagal. Periksa kembali email/username dan password Anda.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Fast</title>
    <link rel="stylesheet" href="css/login-signup.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
</head>

<body>
    <div class="login">
        <div class="login-box">
            <h1>Member Login</h1>
            <br>
            <form method="POST" action="">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" required><br><br>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div class="forget-pss">
                    <a href="#">Forget Password</a><br><br>
                </div>
                    <button type="submit">Login</button>
            </form>
        <p>Don't have an account? <a href="signup.php">Sign Up Here</a></p>
        <br>
        <p>Or login Ussing</p>
            <div class="sosmed-signup">
                <ul>
                    <li>
                        <a href="#"><i class="fab fa-facebook-f icon"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fab fa-google icon"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fab fa-twitter icon"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>