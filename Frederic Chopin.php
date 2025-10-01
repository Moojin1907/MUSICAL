<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $jam = $_POST['jam'];

    if ($jenis == "Motor") $tarif = 2000;
    elseif ($jenis == "Mobil") $tarif = 5000;
    else $tarif = 10000;

    $total = $tarif * $jam;

    if ($jam > 10) $diskon = 0.1 * $total;
    else $diskon = 0;

    $bayar = $total - $diskon;

    $hasil = "Plat: $plat <br> Kendaraan: $jenis <br> Lama: $jam jam <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Program 3</title>
</head>
<body>
<div class="container">
    <h2>Program Parkir Kendaraan</h2>
    <form method="post">
        <input type="text" name="plat" placeholder="Plat Nomor" required>
        <select name="jenis">
            <option value="Motor">Motor (Rp 2.000/jam)</option>
            <option value="Mobil">Mobil (Rp 5.000/jam)</option>
            <option value="Bus">Bus (Rp 10.000/jam)</option>
        </select>
        <input type="number" name="jam" placeholder="Lama Parkir (jam)" required>
        <button type="submit">Hitung</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>