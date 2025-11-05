<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = htmlspecialchars($_POST['nama']);
    $tempat   = htmlspecialchars($_POST['tempat']);
    $tgl      = $_POST['tgl'];
    $bln      = $_POST['bln'];
    $thn      = $_POST['thn'];
    $alamat   = nl2br(htmlspecialchars($_POST['alamat']));
    $jk       = htmlspecialchars($_POST['jk']);
    $sekolah  = htmlspecialchars($_POST['sekolah']);
    $uan      = htmlspecialchars($_POST['uan']);

    echo "<h2>Data Pendaftaran Mahasiswa Baru</h2>";
    echo "Nama Lengkap: $nama<br>";
    echo "Tempat Lahir: $tempat<br>";
    echo "Tanggal Lahir: $tgl-$bln-$thn<br>";
    echo "Alamat: $alamat<br>";
    echo "Jenis Kelamin: $jk<br>";
    echo "Asal Sekolah: $sekolah<br>";
    echo "Nilai UAN: $uan<br>";
} else {
    echo "Form belum dikirim.";
}
?>