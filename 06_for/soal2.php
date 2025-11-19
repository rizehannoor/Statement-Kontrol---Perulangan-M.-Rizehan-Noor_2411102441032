<html>
<body>

<h3>Hasil Persamaan x + y + z = 25</h3>

<?php
$jumlah = 0;

for ($x = 1; $x <= 23; $x++) {
    // Loop y dibatasi agar z sisa minimal 1
    for ($y = 1; $y <= (24 - $x); $y++) {
        
        $z = 25 - $x - $y;
        
        echo "x=$x, y=$y, z=$z <br>";
        $jumlah++;
    }
}

echo "<h3>Total Penyelesaian: $jumlah</h3>";
?>

</body>
</html>