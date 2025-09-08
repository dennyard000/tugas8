<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Switch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator Sederhana (Switch Case)</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Angka 1" required>
        <input type="number" name="angka2" placeholder="Angka 2" required>
        <select name="operasi">
            <option value="tambah">+</option>
            <option value="kurang">-</option>
            <option value="kali">×</option>
            <option value="bagi">÷</option>
        </select>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $a = $_POST['angka1'];
        $b = $_POST['angka2'];
        $op = $_POST['operasi'];

        switch ($op) {
            case "tambah":
                echo "Hasil: " . ($a + $b);
                break;
            case "kurang":
                echo "Hasil: " . ($a - $b);
                break;
            case "kali":
                echo "Hasil: " . ($a * $b);
                break;
            case "bagi":
                echo $b != 0 ? "Hasil: " . ($a / $b) : "Error: Tidak bisa dibagi nol!";
                break;
            default:
                echo "Operasi tidak dikenal.";
        }
    }
    ?>
</body>
</html>
