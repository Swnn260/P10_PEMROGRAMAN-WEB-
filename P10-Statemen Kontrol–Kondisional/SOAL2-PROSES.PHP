<html>
<head>
<title>Hasil Hitung Gaji Karyawan Honorer</title>
</head>
<body>
<h1>Hasil Hitung Gaji Karyawan Honorer</h1>

<?php
$jam = $_POST['jam'];

// Validasi input: harus angka positif
if (!is_numeric($jam) || $jam < 0) {
    echo "<p>Mohon masukkan jumlah jam kerja yang valid (bilangan positif).</p>";
} else {
    $jam = floatval($jam); // Mengubah ke float untuk jam pecahan jika diperlukan

    $upah_normal = 2000; // Rp per jam normal
    $upah_lembur = 3000; // Rp per jam lembur
    $batas_normal = 48; // Jam maksimal normal

    if ($jam <= $batas_normal) {
        $gaji_normal = $jam * $upah_normal;
        $gaji_lembur = 0;
    } else {
        $gaji_normal = $batas_normal * $upah_normal;
        $jam_lembur = $jam - $batas_normal;
        $gaji_lembur = $jam_lembur * $upah_lembur;
    }

    $total_gaji = $gaji_normal + $gaji_lembur;

    echo "<p>Jumlah jam kerja: <b>$jam jam</b></p>";
    echo "<p>Gaji normal (maks 48 jam): Rp. " . number_format($gaji_normal, 0, ',', '.') . "</p>";
    echo "<p>Gaji lembur: Rp. " . number_format($gaji_lembur, 0, ',', '.') . "</p>";
    echo "<p><b>Total gaji: Rp. " . number_format($total_gaji, 0, ',', '.') . "</b></p>";
}
?>

</body>
</html>