<?php
$suly = $_GET['suly'] ?? 0;           // kg
$magassag = $_GET['magassag'] ?? 0;   // centiméter vagy méter?
 
$bmi = 0;
$kategoria = "";
 
// Ha a magasság nagyobb, mint 3 (pl 175 cm), akkor feltételezzük, hogy cm-ben van, és átváltjuk méterbe
if ($magassag > 3) {
    $magassag = $magassag / 100;
}
 
if ($magassag > 0) {
    $bmi = $suly / ($magassag * $magassag);
 
    if ($bmi < 16) {
        $kategoria = "súlyos soványság";
    } elseif ($bmi < 17) {
        $kategoria = "mérsékelt soványság";
    } elseif ($bmi < 18.5) {
        $kategoria = "enyhe soványság";
    } elseif ($bmi < 25) {
        $kategoria = "normális testsúly";
    } elseif ($bmi < 30) {
        $kategoria = "túlsúlyos";
    } elseif ($bmi < 35) {
        $kategoria = "I. fokú elhízás";
    } elseif ($bmi < 40) {
        $kategoria = "II. fokú elhízás";
    } else {
        $kategoria = "III. fokú (súlyos) elhízás";
    }
}
?>
 
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8" />
    <title>BMI kalkulátor</title>
</head>
<body>
    <h1>Testtömegindex kalkulátor</h1>
    <form action="" method="get">
        <label for="suly">Testsúly:</label>
        <input type="number" step="0.1" id="suly" name="suly" value="<?php echo $suly; ?>">
 
        <label for="magassag">Magasság:</label>
        <input type="number" step="0.01" id="magassag" name="magassag" value="<?php echo $magassag; ?>">
 
        <button type="submit">Számol</button>
    </form>
 
    <?php if ($bmi > 0): ?>
        <p>A BMI értéke: <?php echo number_format($bmi, 2); ?></p>
        <p>Kategória: <?php echo $kategoria; ?></p>
    <?php else: ?>
        <p>Kérlek adj meg helyes adatokat!</p>
    <?php endif; ?>
 
    <p>Súly = <?php echo $suly; ?> kg, Magasság = <?php echo $magassag; ?> m, BMI = <?php echo number_format($bmi, 2); ?></p>
</body>
</html>