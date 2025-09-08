<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Function</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator Sederhana (Function)</h2>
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
    function tambah($a, $b) { return $a + $b; }
    function kurang($a, $b) { return $a - $b; }
    function kali($a, $b) { return $a * $b; }
    function bagi($a, $b) { return $b != 0 ? $a / $b : "Error: Tidak bisa dibagi nol!"; }

    if (isset($_POST['hitung'])) {
        $a = $_POST['angka1'];
        $b = $_POST['angka2'];
        $op = $_POST['operasi'];

        switch ($op) {
            case "tambah": echo "Hasil: " . tambah($a, $b); break;
            case "kurang": echo "Hasil: " . kurang($a, $b); break;
            case "kali": echo "Hasil: " . kali($a, $b); break;
            case "bagi": echo "Hasil: " . bagi($a, $b); break;
        }
    }
    ?>
</body>
</html>
