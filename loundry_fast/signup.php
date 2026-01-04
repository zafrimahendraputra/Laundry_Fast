<?php
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validasi password
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/', $password)) {
        echo "<script>alert('Password harus mengandung huruf, angka, dan simbol. Panjang minimal 8 karakter.');</script>";
    } elseif ($password !== $confirm_password) {
        echo "<script>alert('Password dan Confirm Password tidak sama!');</script>";
    } else {
        // Periksa apakah email sudah terdaftar
        $check_email_query = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check_email_query);

        if ($result->num_rows > 0) {
            echo "<script>alert('Email sudah terdaftar.');</script>";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Simpan data ke database
            $sql = "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$hashed_password')";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Pendaftaran berhasil!');</script>";
                echo "<script>window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Terjadi kesalahan: {$conn->error}');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loundry Fast</title>
    <link rel="stylesheet" type="text/css" href="css/login-signup.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
</head>

<body>
    <div class="signup">
        <div class="signup-box">
            <h1>Member SignUp</h1>
            <form method="POST" action="">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required><br>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required><br>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required><br>
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required><br>
                <button type="submit">SignUp</button>
            </form>
            <p>Already Have an Account? <a href="login.php">Login Here</a></p>
            <br>
            <p>Or SignUp Using</p>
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
