<html lang="en">
<head>
    <title>Reservasi</title>
<style>
body{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-image: url('fotoberanda.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    margin: 0;
}
form{
    width: 40%;
    height: 550px;
    border-radius: 7px;
    box-shadow: 0px 0px 3px #000000;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
    right: 30px;
    top: 30px;
    background-color:white;
}
input{
    border: none;
    border-bottom: 2px solid #D3D3D3;
    padding: 8px 0;
    outline: none;
    background: transparent;
}
.inputnama{
    position:absolute;
    width:218px;
    height:30px;
    left:430px;
    font-size:15px;
    top:87px;
    padding: 2px;
}
.inputtelp{
    position:absolute;
    width:218px;
    height:30px;
    right:430px;
    font-size:15px;
    top:87px;
    padding: 2px;
}
.inputkapasitas{
    position:absolute;
    width:218px;
    height:30px;
    left:430px;
    font-size:15px;
    top:170px;
    padding: 2px;
}
.checkin{
    position:absolute;
    width:214px;
    height:30px;
    left:430px;
    top:250px;
}
.checkout{
    position:absolute;
    width:214px;
    height:30px;
    right:430px;
    top:250px;
}
.hitung{
    position:absolute;
    left:438px;
    top:340px;
    background-color:black;
    color:white;
    border-Radius:5px;
}
#tipekamar{
    position:absolute;
    width:223px;
    height:30px;
    right:430px;
    font-size:15px;
    top:175px;
    padding: 2px;
}
input, select {
    margin: 10px;
    padding: 5px;
}
button {
    padding: 4px 20px;
    cursor: pointer;
}
#hasil {
    font-size: 18px;
    position:absolute;
    top:340px;
    right:440px;
    text-decoration:underline;
}
select{
    width: 100%;
    padding: 16px 20px;
    border: none;
    border-radius: 4px;
    background-color: #f1f1f1;
    color:#808080;
}
.bar{
    position: absolute;
    background-color:black;
    width:486px;
    height:1px;
    bottom:270px;
}
.wrappbank{
    position:absolute;
    bottom:170px;
    width:489px;
    left:428px;
}
.btnsimpanbatal{
    position: relative;
    left:165px;
    top:220px;
}
.btn_pesan{
    background-color:black;
    color:white;
    border-Radius:5px;
}
.btn_batal{
    border-Radius:5px;
}
</style>
</head>

<body>
    <form id="reservasiForm" method="POST" action="koneksi_reservasi.php">
            <input type="text" name="nama" class="inputnama" placeholder="Nama Lengkap.." required>
            <input type="text" name="telepon" class="inputtelp" placeholder="Nomor Telepon.." required>
            <input type="text" name="kapasitas" class="inputkapasitas" placeholder="Kapasitas.." required>
            <input type="date" id="checkin" name="checkin" class="checkin" required>
            <input type="date" id="checkout" name="checkout" class="checkout" required>
        <select id="tipekamar" name="tipekamar" required>
            <option value="">Tipe Kamar</option>
            <option value="325000">Standard Room - Rp 325.000/malam</option>
            <option value="384000">Superior Room - Rp 384.000/malam</option>
            <option value="475000">Deluxe Room - Rp 475.000/malam</option>
        </select>
            <button type="button" onclick="hitungHarga()" class="hitung">Total</button>
        <div id="hasil" class="hasil"></div>
        <div class="bar"></div>
        <div class="wrappbank">
        <select name="pembayaran" required>
            <option value="">Pembayaran..</option>
            <option value="BCA">Bank Central Asia (BCA)</option>
            <option value="BNI">Bank Negara Indonesia (BNI)</option>
            <option value="BRI">Bank Rakyat Indonesia (BRI)</option>
            <option value="Mandiri">Bank Mandiri</option>
        </select>
        </div>
        <div class="btnsimpanbatal">
            <button type="button" class="btn_batal" onclick="confirmRedirect()">Batal</button>
            <button type="submit" class="btn_pesan">Pesan</button>
        </div>
    </form>
    <script>
        function confirmRedirect() {
        if (confirm("Apakah Anda yakin untuk membatalkan?")) {
            window.location.href = 'index.php';
        }
    }
    </script>
    <script>
        function hitungHarga() {
        const checkin = new Date(document.getElementById('checkin').value);
        const checkout = new Date(document.getElementById('checkout').value);
        const hargaPerMalam = parseInt(document.getElementById('tipekamar').value);

        if (!checkin || !checkout || checkin >= checkout) {
        document.getElementById('hasil').innerText = "Tanggal tidak valid. Pastikan Check-Out lebih dari Check-In.";
        return;
        } 
        if (isNaN(hargaPerMalam)) {
        document.getElementById('hasil').innerText = "Silakan pilih tipe kamar terlebih dahulu.";
        return;
        }

        const waktu = checkout - checkin;
        const hari = waktu / (1000 * 60 * 60 * 24); 

        const totalHarga = hari * hargaPerMalam;

        document.getElementById('hasil').innerText = `Rp ${totalHarga.toLocaleString('id-ID')}`;
        }
    </script>
</body>
</html>