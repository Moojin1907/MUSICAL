<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $tiket = $_POST['tiket'];

    if ($jenis == "Kereta") $harga = 50000;
    elseif ($jenis == "Pesawat") $harga = 300000;
    elseif ($jenis == "Kapal") $harga = 150000;
    else $harga = 100000;

    $total = $harga * $tiket;

    if ($tiket >= 3) $diskon = 0.15 * $total;
    else $diskon = 0;

    $bayar = $total - $diskon;

    $hasil = "Nama: $nama <br> Transportasi: $jenis <br> Tiket: $tiket <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Program 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Pemesanan Tiket Transportasi</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Penumpang" required>
        <select name="jenis">
            <option value="Kereta">Kereta (Rp 50.000)</option>
            <option value="Pesawat">Pesawat (Rp 300.000)</option>
            <option value="Kapal">Kapal (Rp 150.000)</option>
            <option value="Bus">Bus (Rp 100.000)</option>
        </select>
        <input type="number" name="tiket" placeholder="Jumlah Tiket" required>
        <button type="submit">Pesan</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>