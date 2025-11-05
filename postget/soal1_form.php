<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Soal 1 - Hitung Saldo Akhir</title>
</head>
<body>
<h2>Soal 1 : Hitung Saldo Akhir</h2>
<form action="soal1_proses.php" method="post">
  <label>Saldo Awal (Rp): <input type="number" name="saldo" value="1000000" required></label><br><br>
  <label>Bunga per bulan (%): <input type="number" step="0.01" name="bunga" value="0.25" required></label><br><br>
  <label>Lama (bulan): <input type="number" name="bulan" value="11" required></label><br><br>
  <button type="submit">Hitung</button>
  <button type="reset">Reset</button>
</form>
</body>
</html>