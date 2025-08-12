<?php
$host = "127.0.0.1:3307";
$username = "root"; 
$password = ""; 
$database = "vellura_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nama = $_POST['nama'];
$telepon = $_POST['telepon'];
$kapasitas = $_POST['kapasitas'];
$checkin = $_POST['checkin'];
$checkout = $_POST['checkout'];
$tipekamar = $_POST['tipekamar'];
$pembayaran = $_POST['pembayaran'];

$kode_kamar = strtoupper(substr(md5(time()), 0, 10));

$sql = "INSERT INTO reservasi (nama, telepon, kapasitas, checkin, checkout, tipekamar, pembayaran, kode_kamar)
        VALUES ('$nama', '$telepon', '$kapasitas', '$checkin', '$checkout', '$tipekamar', '$pembayaran', '$kode_kamar')";

if ($conn->query($sql) === TRUE) {
    echo "<div style='text-align: center; font-size: 24px; font-weight: bold;'>";
    echo "Transaksi Berhasil! Kode Kamar: $kode_kamar";
    echo "</div>";
} else {
    echo "<div style='text-align: center; font-size: 24px; font-weight: bold; color: red;'>";
    echo "Error: " . $sql . "<br>" . $conn->error;
    echo "</div>";
}
$conn->close();
?>

