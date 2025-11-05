<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saldo = floatval($_POST['saldo']);
    $bunga = floatval($_POST['bunga']);
    $bulan = intval($_POST['bulan']);

    $r = $bunga / 100;                   // ubah ke desimal
    $bunga_per_bulan = $saldo * $r;
    $total_bunga = $bunga_per_bulan * $bulan;
    $saldo_akhir = $saldo + $total_bunga;

    echo "<h2>Hasil Perhitungan</h2>";
    echo "Saldo Awal: Rp " . number_format($saldo,0,',','.') . "<br>";
    echo "Bunga per Bulan: $bunga% = Rp " . number_format($bunga_per_bulan,0,',','.') . "<br>";
    echo "Lama: $bulan bulan<br>";
    echo "Total Bunga: Rp " . number_format($total_bunga,0,',','.') . "<br>";
    echo "<strong>Saldo Akhir: Rp " . number_format($saldo_akhir,0,',','.') . "</strong>";
} else {
    echo "Form belum dikirim.";
}
?>