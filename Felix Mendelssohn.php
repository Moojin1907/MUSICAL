<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $jumlah = $_POST['jumlah'];

    if ($layanan == "Kiloan") $harga = 7000;
    elseif ($layanan == "Express") $harga = 10000;
    else $harga = 5000;

    $total = $harga * $jumlah;

    if ($jumlah >= 10) $diskon = 0.2 * $total;
    elseif ($jumlah >= 5) $diskon = 0.1 * $total;
    else $diskon = 0;

    $bayar = $total - $diskon;

    $hasil = "Nama: $nama <br> Layanan: $layanan <br> Jumlah: $jumlah <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Program 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Layanan Laundry</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Pelanggan" required>
        <select name="layanan">
            <option value="Kiloan">Laundry Kiloan (Rp 7.000/kg)</option>
            <option value="Express">Laundry Express (Rp 10.000/kg)</option>
            <option value="Satuan">Laundry Satuan (Rp 5.000/pcs)</option>
        </select>
        <input type="number" name="jumlah" placeholder="Jumlah (kg/pcs)" required>
        <button type="submit">Cuci</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>