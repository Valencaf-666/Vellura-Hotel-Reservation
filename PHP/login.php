<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="style.css?v=1">
    <title>Login akun</title>
</head>
<body>
      
<?php
if(isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT*FROM user where username= '$username'
    and password= '$password'");

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_array($query);
        $_SESSION['user'] = $data ;
        echo '<script>alert("Selamat Datang '.$data['username'].'"); location.href=
        "index.php";</script>';
    } else {
        echo '<script>alert("Username dan password tidak sesuai.");</script>';
    }
}
?>

<div class="animasigambar">
 <div class="formlogin">
   <form method="post">
    <table>
        <tr>
            <td colspan="2"></td>
        </tr>
        <tr>
            <img src="User.png" class="usernamelogo">
            <td><input type="text" name="username" class="inputlogin" placeholder="Username.."></td>
        </tr>
        <tr>
           <img src="Pass.png" class="passlogo">
           <td><input type="password" name="password" class="inputlogin" placeholder="Password.."></td>
        </tr>
        <tr>
            <td><button type="submit" class="Login">Masuk</button>
        <center>
        <div class="wrappdaftar">
            <Text>Belum memiliki akun?</Text>
            <a href="daftar.php"class="buttondaftar">Daftar</a>
        </div>
        </center>
        </tr>
    </table>
   </form>

  </div>
    <img src="foto.jpg" class="fotologin">
    <img src="foto2.jpg" class="fotologin2">
    <text class="textlogin">Login akun</text>
</div>
</body>
</html>