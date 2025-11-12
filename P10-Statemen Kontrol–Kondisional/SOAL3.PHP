<html>
<head>
<title>Hitung Gaji Karyawan Honorer Berdasarkan Golongan</title>
</head>
<body>
<h1>Hitung Gaji Karyawan Honorer Berdasarkan Golongan</h1>

<form method="post" action="SOAL3-PROSES.php">
    <table>
        <tr>
            <td>Masukkan jumlah jam kerja dalam satu minggu:</td>
            <td><input type="text" name="jam" required></td>
        </tr>
        <tr>
            <td>Pilih golongan karyawan:</td>
            <td>
                <select name="golongan" required>
                    <option value="">-- Pilih Golongan --</option>
                    <option value="A">A (Rp. 4.000 per jam)</option>
                    <option value="B">B (Rp. 5.000 per jam)</option>
                    <option value="C">C (Rp. 6.000 per jam)</option>
                    <option value="D">D (Rp. 7.500 per jam)</option>
                </select>
            </td>
        </tr>
    </table>
    <input type="submit" value="Hitung Gaji">
</form>

</body>
</html>