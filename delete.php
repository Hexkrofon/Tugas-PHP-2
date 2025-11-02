<?php
session_start();
include "Koneksi.php";

$message = "";

if (isset($_POST['delete'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah user ada
    $check_query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $check_result = mysqli_query($koneksi, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Hapus akun
        $delete_query = "DELETE FROM users WHERE username='$username'";
        mysqli_query($koneksi, $delete_query) or die(mysqli_error($koneksi));
        $message = "Akun dengan username '$username' berhasil dihapus.";

        // Logout otomatis
        session_unset();
        session_destroy();
    } else {
        $message = "Username atau password salah. Tidak dapat menghapus akun.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Akun</title>
</head>
<body>
    <?php include "layout/header.html"; ?>

    <h2>Hapus Akun</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form action="delete.php" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        
        <input type="submit" name="delete" value="Hapus Akun">
    </form>
<?php include "layout/footer.html"; ?>
</body>
</html>
