<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username di database
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && $result->num_rows > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['is_login'] = true;
            $_SESSION['username'] = $user['username'];
            echo "Login Sukses";
            header("Location: index.php");
            exit;
        } else {
            echo "Password salah";
        }
    } else {
        echo "Username tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Reset Password</title>
</head>
<body>
    <?php include "layout/header.html"; ?>

    <h1>Login</h1>

    <!-- FORM LOGIN -->
    <form action="login.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <input type="submit" name="login" value="Login">
    </form>

    <a href="reset.php">Lupa password</a>

    <?php include "layout/footer.html"; ?>
</body>
</html>
