<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Eval</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator Sederhana (Eval)</h2>
    <form method="post">
        <input type="text" name="ekspresi" placeholder="Contoh: 5+3*2" required>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $exp = $_POST['ekspresi'];

        // Hanya izinkan angka dan operator
        if (preg_match('/^[0-9+\-*/(). ]+$/', $exp)) {
            eval("\$hasil = $exp;");
            echo "Hasil: $hasil";
        } else {
            echo "Ekspresi tidak valid!";
        }
    }
    ?>
</body>
</html>
