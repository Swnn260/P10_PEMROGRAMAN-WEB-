<html>
<head>
<title>Jumlah Hari dalam Bulan Saat Ini</title>
</head>
<body>
<h1>Jumlah Hari dalam Bulan Saat Ini</h1>

<?php
// memanggil bulan dan tahun saat ini
$bulan = date('n'); // Bulan dalam angka (1-12)
$tahun = date('Y'); // Tahun saat ini

// Cek apakah tahun kabisat
$is_kabisat = (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0));

// Array nama bulan yang akan di tampilan
$nama_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

// menggunakan switch untuk menentukan jumlah hari
switch ($bulan) {
    case 1: // Januari
    case 3: // Maret
    case 5: // Mei
    case 7: // Juli
    case 8: // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlah_hari = 31;
        break;
    case 4: // April
    case 6: // Juni
    case 9: // September
    case 11: // November
        $jumlah_hari = 30;
        break;
    case 2: // Februari
        $jumlah_hari = $is_kabisat ? 29 : 28;
        break;
    default:
        $jumlah_hari = 'Tidak valid';
        break;
}

// Menampilkan hasil
echo "<p>Bulan saat ini: <b>" . $nama_bulan[$bulan] . " $tahun</b></p>";
echo "<p>Jumlah hari: <b>$jumlah_hari hari</b></p>";
if ($bulan == 2) {
    echo "<p>(Tahun $tahun " . ($is_kabisat ? 'adalah' : 'bukan') . " tahun kabisat)</p>";
}
?>

</body>
</html>