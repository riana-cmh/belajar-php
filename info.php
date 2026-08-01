<!DOCTYPE html>
<html>
<head>
    <title>Lucky Student</title>
</head>
<body>

<h1>🎉 Lucky Student 🎉</h1>

<?php

$nama = [
    "Andi",
    "Budi",
    "Citra",
    "Dina",
    "Eka",
    "Fajar",
    "Rina",
    "Salsa"
];

$acak = $nama[array_rand($nama)];

echo "<h2>Hari ini yang beruntung adalah...</h2>";

echo "<h1 style='color:blue'>$acak</h1>";

?>

</body>
</html>