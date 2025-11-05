<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jumlah = intval($_POST['jumlah']);
    $pecahan = [100000,50000,20000,5000,100,50];
    $hasil = [];
    $sisa = $jumlah;

    foreach ($pecahan as $p) {
        $lembar = intdiv($sisa, $p);
        $hasil[$p] = $lembar;
        $sisa -= $lembar * $p;
    }

    echo "<h2>Pecahan untuk Rp " . number_format($jumlah,0,',','.') . "</h2>";
    echo "<table border='1' cellpadding='5'><tr><th>Pecahan</th><th>Lembar</th></tr>";
    foreach ($hasil as $nilai=>$lembar) {
        echo "<tr><td>Rp " . number_format($nilai,0,',','.') . "</td><td>$lembar</td></tr>";
    }
    echo "</table>";

    if ($sisa>0) echo "<p>Sisa tidak terpecah: Rp " . number_format($sisa,0,',','.') . "</p>";
} else {
    echo "Form belum dikirim.";
}
?>