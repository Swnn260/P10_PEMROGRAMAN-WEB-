<html>
<head>
<title>Hasil Cek Tahun Kabisat</title>
</head>
<body>
<h1>Hasil Cek Tahun Kabisat</h1>

<?php
$tahun = $_POST['tahun'];

// Validasi input angka
if (!is_numeric($tahun) || intval($tahun) <= 0) {
    echo "<p>Mohon masukkan tahun yang valid (bilangan bulat positif).</p>";
} else {
    $tahun = intval($tahun);

    // Cek tahun kabisat
    if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
        echo "<p>Tahun <b>$tahun</b> adalah tahun kabisat.</p>";
    } else {
        echo "<p>Tahun <b>$tahun</b> bukan tahun kabisat.</p>";
    }
}
?>

</body>
</html>
