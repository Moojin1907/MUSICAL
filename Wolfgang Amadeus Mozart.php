<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];

    $harga = ($jenis == "2D") ? 40000 : (($jenis == "3D") ? 60000 : 100000);
    $total = $harga * $jumlah;

    if ($jumlah >= 5) {
        $diskon = 0.2 * $total;
    } elseif ($jumlah >= 3) {
        $diskon = 0.1 * $total;
    } else {
        $diskon = 0;
    }

    $bayar = $total - $diskon;

    $hasil = "Nama: $nama <br> Jenis Film: $jenis <br> Jumlah Tiket: $jumlah <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Total Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Program 1</title>
</head>
<body>
<div class="container">
    <h2>Pemesanan Tiket Bioskop</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Pembeli" required>
        <select name="jenis">
            <option value="2D">2D (Rp 40.000)</option>
            <option value="3D">3D (Rp 60.000)</option>
            <option value="IMAX">IMAX (Rp 100.000)</option>
        </select>
        <input type="number" name="jumlah" placeholder="Jumlah Tiket" required>
        <button type="submit">Pesan</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>