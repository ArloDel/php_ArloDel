<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Person & Hobi</title>
  <style>
    form {
      border: 1px solid black;
      padding: 15px;
      width: 300px;
      margin: 20px auto;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 20px auto;
    }
    th, td {
      border: 1px solid #000;
      padding: 8px;
    }
    th {
      background-color: #f2f2f2;
    }
  </style>
</head>
<body>



<?php 

$connection = mysqli_connect("localhost","root","","tes_terakorp_soal3");


if(mysqli_connect_error()) {
    echo "Failed to connect to Mysql:".mysqli_connect_error();
    exit();
}

    $nama   = isset($_GET['nama']) ? $_GET['nama'] : '';
    $alamat = isset($_GET['alamat']) ? $_GET['alamat'] : '';
    $hobi   = isset($_GET['hobi']) ? $_GET['hobi'] : '';

 $sql = "SELECT p.id, p.nama, p.alamat, GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobis
            FROM person p
            LEFT JOIN hobi h ON p.id = h.person_id
            WHERE 1=1";

        if (!empty($nama)) {
        $sql .= " AND p.nama LIKE '%".$connection->real_escape_string($nama)."%'";
    }
    if (!empty($alamat)) {
        $sql .= " AND p.alamat LIKE '%".$connection->real_escape_string($alamat)."%'";
    }
    if (!empty($hobi)) {
        $sql .= " AND h.hobi LIKE '%".$connection->real_escape_string($hobi)."%'";
    }

$sql .= " GROUP BY p.id, p.nama, p.alamat ORDER BY p.id ASC";

    $result = $connection->query($sql);

echo "<table>";
echo "<tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Hobi</th></tr>";


if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['nama']."</td>";
        echo "<td>".$row['alamat']."</td>";
        echo "<td>".($row['hobis'] ?: '-')."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}

echo "</table>";

$connection->close();
?>
<h2 style="text-align:center;">Search Person & Hobi</h2>

<form method="get">
  <label>Nama : </label>
  <input type="text" name="nama" value="<?php echo isset($_GET['nama']) ? htmlspecialchars($_GET['nama']) : ''; ?>">
  <br><br>
  <label>Alamat : </label>
  <input type="text" name="alamat" value="<?php echo isset($_GET['alamat']) ? htmlspecialchars($_GET['alamat']) : ''; ?>">
  <br><br>
  <label>Hobi : </label>
  <input type="text" name="hobi" value="<?php echo isset($_GET['hobi']) ? htmlspecialchars($_GET['hobi']) : ''; ?>">
  <br><br>
  <input type="submit" value="SEARCH">
</form>
</body>
</html>