<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pertemuan Pertama PHP BERSAMA IBU RIANA</title>

    <!-- Menghubungkan CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>🚀 Belajar Pemrograman Web</h1>

    <h2>HTML + CSS + JavaScript + PHP</h2>
    <h2>SMK AL HADIID CILEUNGSI</h2>

    <hr>

    <?php
    date_default_timezone_set("Asia/Jakarta");

    echo "<p><b>Hari :</b> " . date("l") . "</p>";
    echo "<p><b>Tanggal :</b> " . date("d-m-Y") . "</p>";
    echo "<p><b>Jam :</b> " . date("H:i:s") . "</p>";
    ?>

    <button onclick="sapa()">
        Klik Saya
    </button>

</div>

<script src="script.js"></script>

</body>
</html>