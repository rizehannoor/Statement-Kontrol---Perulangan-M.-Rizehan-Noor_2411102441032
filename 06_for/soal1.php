<html>
<body>

<form method="post">
    Saldo Awal: <input type="number" name="saldo" value="1000000"><br>
    Jangka Waktu (Bulan): <input type="number" name="bulan"><br>
    <button type="submit">Hitung</button>
</form>

<?php
if ($_POST) {
    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];

    for ($i = 1; $i <= $bulan; $i++) {
        // Jika saldo < 1.1jt bunga 3%, jika tidak 4%
        $bunga_persen = ($saldo < 1100000) ? 0.03 : 0.04; 
        $bunga = ($bunga_persen / 12) * $saldo;
        $saldo = $saldo + $bunga - 9000; // Saldo + Bunga - Admin
    }

    echo "<h3>Saldo Akhir: Rp " . (int)$saldo . "</h3>";
}
?>

</body>
</html>