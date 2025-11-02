<?php
// ========== MENU RESET PASSWORD ==========
if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    // Periksa apakah username ada
    $check_query = "SELECT * FROM users WHERE username='$username'";
    $check_result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $update_query = "UPDATE users SET password='$new_password' WHERE username='$username'";
        mysqli_query($koneksi, $update_query) or die(mysqli_error($koneksi));
        echo "Password untuk user '$username' berhasil direset!";
    } else {
        echo "Username tidak ditemukan!";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php include "layout/header.html"; ?>
            <!-- FORM RESET PASSWORD -->
        <h3>Reset Password</h3>
        <form action="login.php" method="POST">
            <label for="username">username:</label>
            <input type="text" id="username" name="username" required><br><br>
            
            <label for="new_password">Password Baru:</label>
            <input type="password" id="new_password" name="new_password" required><br><br>

            <input type="submit" name="update" value="Reset Password">
        </form>
<?php include "layout/footer.html"; ?>
</body>
</html>