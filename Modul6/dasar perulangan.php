<!DOCTYPE html>
<html>
<head>
    <title>Latihan Kondisi PHP</title>
</head>
<body>
    <h1>Kategori Nilai</h1>

    <?php
    $nilai = 85;

    echo "<p>Nilai Anda: $nilai</p>";

    if ($nilai > 90) {
        echo "<p>Sangat Baik</p>";
    } elseif ($nilai > 80) {
        echo "<p>Baik</p>";
    } elseif ($nilai > 70) {
        echo "<p>Cukup</p>";
    } else {
        echo "<p>Kurang</p>";
    }
    ?>
</body>
</html>