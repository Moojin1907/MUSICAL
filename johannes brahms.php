<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $lapangan = $_POST['lapangan'];
    $jam = $_POST['jam'];

    if ($lapangan == "Futsal") $harga = 100000;
    elseif ($lapangan == "Basket") $harga = 80000;
    else $harga = 50000;

    $total = $harga * $jam;

    if ($jam >= 5) $diskon = 0.2 * $total;
    elseif ($jam >= 3) $diskon = 0.1 * $total;
    else $diskon = 0;

    $bayar = $total - $diskon;

    $hasil = "Nama: $nama <br> Lapangan: $lapangan <br> Lama: $jam jam <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Program 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Biaya Sewa Lapangan</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Penyewa" required>
        <select name="lapangan">
            <option value="Futsal">Futsal (Rp 100.000/jam)</option>
            <option value="Basket">Basket (Rp 80.000/jam)</option>
            <option value="Badminton">Badminton (Rp 50.000/jam)</option>
        </select>
        <input type="number" name="jam" placeholder="Lama Sewa (jam)" required>
        <button type="submit">Sewa</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>