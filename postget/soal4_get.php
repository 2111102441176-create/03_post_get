<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Soal 4 - Versi GET</title>
</head>
<body>
<h2>Soal 4 : Method GET</h2>

<form action="" method="get">
  <label>Nama: <input type="text" name="nama" required></label><br><br>
  <label>Umur: <input type="number" name="umur" required></label><br><br>
  <button type="submit">Kirim (GET)</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['nama'])) {
    $nama = htmlspecialchars($_GET['nama']);
    $umur = intval($_GET['umur']);
    echo "<h3>Data Diterima via GET</h3>";
    echo "Nama: $nama<br>Umur: $umur<br>";
    echo "<p><b>Perhatikan URL di atas!</b> Data tampil di query string (?nama=...&umur=...)</p>";
}
?>
</body>
</html>