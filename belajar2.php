<!DOCTYPE html>
<html>
<head>
    <title>Nilai Acak</title>
</head>
<body>

<h1>Contoh Program PHP</h1>

<?php

$nilai = rand(50,100);

echo "<h2>Nilai kamu : $nilai</h2>";

if($nilai >= 75){
    echo "<h2 style='color:green'>LULUS 🎉</h2>";
}else{
    echo "<h2 style='color:red'>BELUM LULUS 😅</h2>";
}

?>

</body>
</html>