<?php
$count = 0;

for ($x = 1; $x <= 23; $x++) {
    for ($y = 1; $y <= 23; $y++) {
        $z = 25 - $x - $y;
        if ($z >= 1) {
            echo "x = $x, y = $y, z = $z<br />";
            $count++;
        }
    }
}

echo "<br />Jumlah penyelesaian : $count";
?>