<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Array Map</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator Array (Array Map)</h2>
    <form method="post">
        <input type="text" name="array1" placeholder="Array 1 (misal: 1,2,3)" required>
        <input type="text" name="array2" placeholder="Array 2 (misal: 4,5,6)" required>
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
        $arr1 = explode(",", $_POST['array1']);
        $arr2 = explode(",", $_POST['array2']);
        $op = $_POST['operasi'];

        $arr1 = array_map('intval', $arr1);
        $arr2 = array_map('intval', $arr2);

        $hasil = array_map(function($a, $b) use ($op) {
            switch ($op) {
                case "tambah": return $a + $b;
                case "kurang": return $a - $b;
                case "kali": return $a * $b;
                case "bagi": return $b != 0 ? $a / $b : "Error";
                default: return null;
            }
        }, $arr1, $arr2);

        echo "Hasil: [" . implode(", ", $hasil) . "]";
    }
    ?>
</body>
</html>
