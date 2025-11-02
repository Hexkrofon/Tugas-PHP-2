<?php

if (isset($_POST['update'])) {
 $id = $_POST['id'];
 $username = $_POST['username'];
 $password = $_POST['password'];
 $update_query = "UPDATE users SET username = '$username', password = '$password' WHERE
id = '$id'";
 mysqli_query($koneksi, $update_query) or die(mysqli_error($koneksi));
 echo "Data user dengan ID $id berhasil diperbarui.";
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
        <label for="Reset">Reset:</label>
        <input type="text" id="Reset" name="Reset" required><br><br>
        <input type="submit" name="login">
<?php include "layout/footer.html"; ?>
</body>
</html>