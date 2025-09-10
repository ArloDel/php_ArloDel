<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Multi Step</title>
</head>
<body>
<?php
if (!isset($_POST['nama'])) {
    echo '<form method="post">
            <label>Nama Anda : </label>
            <input type="text" name="nama" required>
            <br><br>
            <input type="submit" value="SUBMIT">
          </form>';
}
// Step 2: Umur
elseif (isset($_POST['nama']) && !isset($_POST['umur'])) {
    $nama = $_POST['nama'];
    echo '<form method="post">
            <input type="hidden" name="nama" value="'.$nama.'">
            <label>Umur Anda : </label>
            <input type="number" name="umur" required>
            <br><br>
            <input type="submit" value="SUBMIT">
          </form>';
}
// Step 3: Hobi
elseif (isset($_POST['nama']) && isset($_POST['umur']) && !isset($_POST['hobi'])) {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    echo '<form method="post">
            <input type="hidden" name="nama" value="'.$nama.'">
            <input type="hidden" name="umur" value="'.$umur.'">
            <label>Hobi Anda : </label>
            <input type="text" name="hobi" required>
            <br><br>
            <input type="submit" value="SUBMIT">
          </form>';
}
// Step 4: Hasil akhir
else {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $hobi = $_POST['hobi'];

    echo '<div style="border:1px solid black; padding:10px;">
            Nama: '.$nama.'<br>
            Umur: '.$umur.'<br>
            Hobi: '.$hobi.'
          </div>';
}
?>
</body>
</html>
