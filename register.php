<?php
include "koneksi.php";

$message = "";

if (isset($_POST['Register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $message = "<div>Username dan password tidak boleh kosong.</div>";
    } else {
        // Cek apakah username sudah ada
        $checkQuery = "SELECT username FROM users WHERE username = ?";
        $stmtCheck = mysqli_prepare($koneksi, $checkQuery);
        mysqli_stmt_bind_param($stmtCheck, "s", $username);
        mysqli_stmt_execute($stmtCheck);
        mysqli_stmt_store_result($stmtCheck);

        if (mysqli_stmt_num_rows($stmtCheck) > 0) {
            $message = "<div>Username '$username' sudah terdaftar. Silakan pilih username lain.</div>";
        } else {
            // Hash password sebelum disimpan
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert data baru
            $insertQuery = "INSERT INTO users (username, password) VALUES (?, ?)";
            $stmtInsert = mysqli_prepare($koneksi, $insertQuery);

            if ($stmtInsert) {
                mysqli_stmt_bind_param($stmtInsert, "ss", $username, $hashedPassword);

                if (mysqli_stmt_execute($stmtInsert)) {
                    $message = "<div>Registrasi berhasil! Username '$username' telah didaftarkan.</div>";
                } else {
                    $message = "<div>Terjadi kesalahan saat registrasi. Coba lagi.</div>";
                }

                mysqli_stmt_close($stmtInsert);
            } else {
                $message = "<div>Gagal mempersiapkan statement.</div>";
            }
        }
        mysqli_stmt_close($stmtCheck);
    }
}
?>

<?php echo $message; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <?php include "layout/header.html"; ?>

    <h1>Register</h1>
    <p>Silakan buat akun baru di bawah ini.</p>

    <form action="register.php" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        
        <input type="submit" name="Register" value="Daftar">
    </form>

    <?php include "layout/footer.html"; ?>
</body>
</html>
