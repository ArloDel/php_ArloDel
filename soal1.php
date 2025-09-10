<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Soal 1</title>
</head>
<body>
<?php
if (isset($_GET['jml'])) {
    $jml = (int) $_GET['jml'];

    echo "<table border='1' cellspacing='0' cellpadding='10'>\n";

    for ($a = $jml; $a > 0; $a--) {
        $total = 0;
        for ($b = $a; $b > 0; $b--) {
            $total += $b;
        }
        echo "<tr><td colspan='$jml'><b>TOTAL: $total</b></td></tr>\n";
        echo "<tr>";
        for ($b = $a; $b > 0; $b--) {
            echo "<td>$b</td>";
        }
        for ($c = $a; $c < $jml; $c++) {
            echo "<td>&nbsp;</td>";
        }
        echo "</tr>\n";
    }

    echo "</table>";
} else {
    echo "Silakan tambahkan parameter ?jml=angka di URL.";
}
?>
</body>
</html>
