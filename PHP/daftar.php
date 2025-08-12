<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="style.css?v=1">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar akun</title>
</head>
<body>
      
<?php
if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        $password = md5($password);
        $query = mysqli_query($koneksi, "INSERT INTO user(username, email, password)
                VALUES('$username', '$email', '$password')");
        if ($query) {
            echo '<script>alert("Selamat, pendaftaran anda berhasil. Silakan login.");</script>';
        } else {
            echo '<script>alert("Pendaftaran gagal.");</script>';
        }
        } else {
            echo '<script>alert("Kolom tidak boleh kosong!");</script>';
    }
}
?>
<div class="animasigambar">
 <div class="formdaftar">
    <form method="post">
    <table>
        <tr>
            <td colspan="2"></td>
        </tr>
        <tr>
        <img src="User.png" class="usernamelogo2">
            <td><input type="text" name="username" class="inputdaftar" placeholder="masukan username.."></td>
        </tr>
        <tr>
            <img src="Email.png" class="emaillogo">
            <td><input type="text" name="email" class="inputdaftar" placeholder="masukan email.."></td>
        </tr>
        <tr>
           <td><input type="password" name="password" class="inputdaftar" placeholder="masukan password.."></td>
        </tr>
        <tr>
            <img src="Pass.png" class="passlogo2">
            <td><button type="submit" class="Daftar">Daftar</button>
        <center>
        <div class="wrapplogin">
            <text>Sudah memiliki akun?</Text>
            <a href="login.php" class="buttondaftar">Masuk</a>
        </div>
        </center>
        </tr>
    </table>
    </form>
 </div>
    <text class="textdaftar">Pendaftaran akun</text>
    <img src="fotodaftar.jpg" class="fotodaftar1">
    <img src="fotoodaftar2.jpg" class="fotodaftar2">
</div>
</body>
</html>