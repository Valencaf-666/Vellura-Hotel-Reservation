<?php
session_start();
if(!isset($_SESSION['user'])) {
    header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vellura Hotel</title>
    <link rel="stylesheet" href="style.css">
<style>
.backgroundpesan{
    background-color:  rgb(22, 22, 22);
    position: absolute;
    width: 100%;
    height:700px;
    top: 755px;
}
.wrapprekomendasi4{
    position: relative;
    background-color: rgb(255, 255, 255);
    width: 410px;
    height: 275px;
    top:240px;
    left:470px;
    border-radius: 7px;
}
.wrapprekomendasi5{
    position: relative;
    background-color: rgb(255, 255, 255);
    width: 410px;
    height: 275px;
    top:-36px;
    left:20px;
    border-radius: 7px;
}
.wrapprekomendasi6{
    position: relative;
    background-color: rgb(255, 255, 255);
    width: 410px;
    height: 275px;
    top:-310px;
    left:918px;
    border-radius: 7px;
}
.backgroundkontak{
    background-color:  rgb(22, 22, 22);
    position: absolute;
    width: 100%;
    height:680px;
    top: 1900px;
}
.judulkontak2{
    font-size: 75px;
    right: 170px;
    top: 1500px;
    position: absolute;
    color: #000000;
}
.slogankontak2{
    font-size: 15px;
    right: 250px;
    top: 1630px;
    position: absolute;
    color: #000000;
}
.barkontak2{
    background-color:#000000;
    width: 450px;
    height: 1px;
    position: absolute;
    top: 1740px;
    right: 163px
}
.judulsosialmedia2{
    font-size: 15px;
    right: 503px;
    top: 1760px;
    position: absolute;
    color: #000000;
}
.sosialmedia2{
    font-size: 16px;
    right: 550px;
    top: 1785px;
    position: absolute;
    color: #000000;
}
.emaildantelp2{
    font-size: 15px;
    right: 160px;
    top: 1760px;
    position: absolute;
    color: #000000;
}
.fotokontak2{
    position:absolute;
    width:400px;
    height:auto;
    top: 1630px;
    left: 140px;
    border-radius: 7px;
}
.rekomendasi4{
    width: 220px;
    height: 275px;
}
.rekomendasi5{
    width: 220px;
    height: 275px;
}
.buttonpesan{
    color: black;
    font-size: 17px;
    border-Radius:8px;
    left:355px;
    top:177px;
    position:absolute;
    text-decoration: underline;
}
.fotoberanda{
    position: absolute;
    width:100%;
    height:auto;
    top:60px;
    max-height: 700px;
}
.wrapplogout{
    position:absolute;
    top: 12px;
    right:30px;
}
.berandalogout{
    background-color: #000000;
    color: rgb(255, 255, 255);
    font-size: 15px;
    border-radius: 8px;
    padding: 7px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: bold;
    left: 485px;
    cursor: pointer;
}
.judul{
    font-size: 75px;
    right: 150px;
    top: 330px;
    position: absolute;
    color: #ffffff;
}
</style>
</head>

<body>
<div class="container">
    <nav>
        <a href="#beranda" class="textcolor">Beranda</a>
        <a href="#pesan" class="textcolor">Pesan</a>
        <a href="#tentangkami" class="textcolor">Tentang Kami</a>
        <a href="#kontak" class="textcolor">Kontak</a>
    </nav>
</div>
    <img src="vellura.png" class="logo">
    <div class="wrapplogout">
        <button type="button" class="berandalogout" onclick="confirmRedirect()">Logout</button>
    </div>
    <section id="pesan">
        <div class="backgroundpesan">
        </div>
        <div class="wrapprekomendasi1">
            <img src="fotorekomendasi1.jpeg" class="rekomendasi1">
            <Text class="textroom">Standard Room</Text>
            <Text class="fasilitas">AC, Lemari, TV LED</Text>
            <Text class="kapasitas">1-4 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 112</Text>
            <Text class="rating">7.5/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 325.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
        <div class="wrapprekomendasi2">
            <img src="fotorekomen2.jpeg" class="rekomendasi2">
            <Text class="textroom">Superior Room</Text>
            <Text class="fasilitas">AC, TV LED, Bathub</Text>
            <Text class="kapasitas">1-3 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 191</Text>
            <Text class="rating">8.5/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 384.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
        <div class="wrapprekomendasi3">
            <img src="fotorekomendasi3.jpeg" class="rekomendasi3">
            <Text class="textroom">Deluxe Room</Text>
            <Text class="fasilitas">AC, TV LED, Wifi, Sofa</Text>
            <Text class="kapasitas">1-5 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 8</Text>
            <Text class="rating">9.5/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 475.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
        <div class="wrapprekomendasi4">
            <img src="fotorekomendasi4.jpeg" class="rekomendasi4">
            <Text class="textroom">Deluxe Room</Text>
            <Text class="fasilitas">AC, TV LED, Wifi, Sofa</Text>
            <Text class="kapasitas">1-5 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 9</Text>
            <Text class="rating">8/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 475.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
        <div class="wrapprekomendasi5">
            <img src="fotorekomendasi5.jpeg" class="rekomendasi4">
            <Text class="textroom">Superior Room</Text>
            <Text class="fasilitas">AC, TV LED, Bathub</Text>
            <Text class="kapasitas">1-3 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 189</Text>
            <Text class="rating">7.5/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 384.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
        <div class="wrapprekomendasi6">
            <img src="fotorekomendasi6.jpeg" class="rekomendasi5">
            <Text class="textroom">Standard Room</Text>
            <Text class="fasilitas">AC, Lemari, TV LED</Text>
            <Text class="kapasitas">1-4 Orang</Text>
            <Text class="lokasi">Jl. Dr. Setiabudi No. 105</Text>
            <Text class="rating">6/10 </Text>
            <Text class="barrekomendasi"></Text>
            <Text class="harga">Rp 325.000</Text>
            <Text class="malam">/malam</Text>
            <img src="Elemen.png" class="elemenrekomendasi">
            <a href="reservasi.php"class="buttonpesan">Pesan</a>
        </div>
</section>

<section id="kontak">
    <div class="backgroundkontak2">
    </div>
    <Text class="judulkontak2">Hubungi Kami</Text>
    <Text class="slogankontak2">Jika Anda memiliki pertanyaan atau membutuhkan<br> informasi umum,
        silakan hubungi kami melalui sosial media<br> untuk meminta informasi yang Anda butuhkan.<br>
        Sebuah kehormatan bagi kami untuk membantu Anda.</Text>
    <Text class="barkontak2"></Text>
    <Text class="judulsosialmedia2">SOSIAL MEDIA :</Text>
    <Text class="sosialmedia2">
        Instagram<br><br>
        Facebook<br><br>
        Twitter<br><br>
    </Text>
    <Text class="emaildantelp2">
        vellurahotelbandung@gmail.com<br><br>
        +62 8125 9821 XXX
    </Text>
    <img src="vellura.png" class="fotokontak2">
    <img src="fotoberanda.png" class="fotoberanda">
</section>

    <Text class="judul">Kenyamanan Anda, Prioritas Kami.</Text>

    <script>
        function confirmRedirect() {
        if (confirm("Apakah Anda yakin ingin keluar?")) {
            window.location.href = 'utama.php';
        }
    }
    </script>
</body>
</html>