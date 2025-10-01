<?php
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $menu = $_POST['menu'];
    $porsi = $_POST['porsi'];

    if ($menu == "Nasi Goreng") $harga = 20000;
    elseif ($menu == "Ayam Geprek") $harga = 15000;
    elseif ($menu == "Mie Ayam") $harga = 12000;
    else $harga = 10000;

    $total = $harga * $porsi;

    if ($porsi >= 10) $diskon = 0.25 * $total;
    elseif ($porsi >= 5) $diskon = 0.15 * $total;
    else $diskon = 0;

    $bayar = $total - $diskon;

    $hasil = "Nama: $nama <br> Menu: $menu <br> Jumlah Porsi: $porsi <br> Total: Rp$total <br> Diskon: Rp$diskon <br><b>Total Bayar: Rp$bayar</b>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Program 2</title>
</head>
<body>
<div class="container">
    <h2>Pemesanan Makanan</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama Pelanggan" required>
        <select name="menu">
            <option value="Nasi Goreng">Nasi Goreng (Rp 20.000)</option>
            <option value="Ayam Geprek">Ayam Geprek (Rp 15.000)</option>
            <option value="Mie Ayam">Mie Ayam (Rp 12.000)</option>
            <option value="Bakso">Bakso (Rp 10.000)</option>
        </select>
        <input type="number" name="porsi" placeholder="Jumlah Porsi" required>
        <button type="submit">Pesan</button>
    </form>
    <div class="result"><?php echo $hasil; ?></div>
</div>
</body>
</html>