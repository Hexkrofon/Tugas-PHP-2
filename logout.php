<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
</head>
<body>
    <?php include "layout/header.html"; ?>
        <h2>Logout berhasil</h2>
        <p><a href="login.php">Klik untuk login kembali</a></p>
    </div>
<?php include "layout/footer.html"; ?>
</body>
</html>
