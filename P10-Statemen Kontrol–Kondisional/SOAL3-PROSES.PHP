<html>
<head>
<title>Hasil Hitung Gaji Karyawan Honorer</title>
</head>
<body>
<h1>Hasil Hitung Gaji Karyawan Honorer</h1>

<?php
$jam = $_POST['jam'];
$golongan = $_POST['golongan'];

// Validasi input jam: harus angka positif
if (!is_numeric($jam) || $jam < 0) {
    echo "<p>Mohon masukkan jumlah jam kerja yang valid (bilangan positif).</p>";
    exit;
} else {
    $jam = floatval($jam);
}

// Tentukan upah per jam berdasarkan golongan
$upah_per_jam = 0;
switch ($golongan) {
    case 'A':
        $upah_per_jam = 4000;
        break;
    case 'B':
        $upah_per_jam = 5000;
        break;
    case 'C':
        $upah_per_jam = 6000;
        break;
    case 'D':
        $upah_per_jam = 7500;
        break;
    default:
        echo "<p>Golongan tidak valid.</p>";
        exit;
}

$upah_lembur = 3000; // Rp per jam lembur, sama untuk semua golongan
$batas_normal = 48; // Jam maksimal normal

if ($jam <= $batas_normal) {
    $gaji_normal = $jam * $upah_per_jam;
    $gaji_lembur = 0;
} else {
    $gaji_normal = $batas_normal * $upah_per_jam;
    $jam_lembur = $jam - $batas_normal;
    $gaji_lembur = $jam_lembur * $upah_lembur;
}

$total_gaji = $gaji_normal + $gaji_lembur;

echo "<p>Jumlah jam kerja: <b>$jam jam</b></p>";
echo "<p>Golongan: <b>$golongan</b> (Upah normal: Rp. " . number_format($upah_per_jam, 0, ',', '.') . " per jam)</p>";
echo "<p>Gaji normal (maks 48 jam): Rp. " . number_format($gaji_normal, 0, ',', '.') . "</p>";
echo "<p>Gaji lembur: Rp. " . number_format($gaji_lembur, 0, ',', '.') . "</p>";
echo "<p><b>Total gaji: Rp. " . number_format($total_gaji, 0, ',', '.') . "</b></p>";
?>

</body>
</html>