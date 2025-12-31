<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengujian RSA</title>
</head>
<body>
    <h1>Pengujian RSA dan Dekripsi File Excel</h1>
    <form action="coa.php" method="post" enctype="multipart/form-data">
        <label for="n">Modulus (n) dalam Hexadecimal:</label><br>
        <input type="text" id="n" name="n" required><br><br>

        <label for="e">Eksponen Publik (e) dalam Hexadecimal:</label><br>
        <input type="text" id="e" name="e" required><br><br>

        <label for="excelFile">Pilih file Excel terenkripsi:</label><br>
        <input type="file" id="excelFile" name="excelFile" accept=".xlsx" required><br><br>

        <input type="submit" value="Upload dan Proses">
    </form>
</body>
</html>
