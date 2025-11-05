<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Soal 3 - Form Pendaftaran</title>
</head>
<body>
<h2>Soal 3 : Form Pendaftaran Mahasiswa Baru</h2>
<form action="soal3_proses.php" method="post">
  <label>Nama Lengkap: <input type="text" name="nama" required></label><br><br>
  <label>Tempat Lahir: <input type="text" name="tempat" required></label><br><br>

  <label>Tanggal Lahir:
    <select name="tgl"><?php for($i=1;$i<=31;$i++) echo "<option>$i</option>"; ?></select>
    <select name="bln"><?php for($i=1;$i<=12;$i++) echo "<option>$i</option>"; ?></select>
    <select name="thn"><?php for($i=1980;$i<=2006;$i++) echo "<option>$i</option>"; ?></select>
  </label><br><br>

  <label>Alamat:<br>
    <textarea name="alamat" rows="3" cols="40" required></textarea>
  </label><br><br>

  Jenis Kelamin:
  <label><input type="radio" name="jk" value="Pria" required>Pria</label>
  <label><input type="radio" name="jk" value="Wanita">Wanita</label><br><br>

  <label>Asal Sekolah: <input type="text" name="sekolah" required></label><br><br>
  <label>Nilai UAN: <input type="text" name="uan" required></label><br><br>

  <button type="submit">Kirim</button>
  <button type="reset">Reset</button>
</form>
</body>
</html>