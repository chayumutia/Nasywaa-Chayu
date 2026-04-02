<?php

// 1. Kondisi positif
$kegiatan = "olahraga";
echo "1. Hanya satu kondisi positif <br>";
if ($kegiatan == "olahraga") {
    echo "Saya memakai baju olahraga.<br><br>";
}

// 2. Kondisi negatif
$ukuran = "tidak pas";
echo "2. Hanya satu kondisi negatif <br>";
if ($ukuran != "pas") {
    echo "Baju tersebut tidak dipakai.<br><br>";
}

// 3. Dua kondisi
$baju = "kotor";
echo "3. Dua kondisi <br>";
if ($baju == "kotor") {
    echo "Baju akan saya cuci.<br><br>";
} else {
    echo "Baju akan saya pakai.<br><br>";
}

// 4. Banyak kondisi
$model = "hoodie";
echo "4. Lebih dari 2 kondisi <br>";

if ($model == "kaos") {
    echo "Dipakai saat santai.<br><br>";
} elseif ($model == "kemeja") {
    echo "Dipakai saat sekolah.<br><br>";
} elseif ($model == "jaket") {
    echo "Dipakai saat dingin.<br><br>";
} elseif ($model == "hoodie") {
    echo "Dipakai saat jalan-jalan.<br><br>";
} elseif ($model == "seragam") {
    echo "Dipakai saat upacara.<br><br>";
} elseif ($model == "olahraga") {
    echo "Dipakai saat olahraga.<br><br>";
} else {
    echo "Pilih baju yang sesuai.<br><br>";
}

// 5. Bersarang
$jenis = "jaket";
$cuaca = "dingin";
echo "5. Kondisi bersarang <br>";

if ($jenis == "jaket") {
    if ($cuaca == "hujan") {
        echo "Jaket dipakai.<br><br>";
    } elseif ($cuaca == "dingin") {
        echo "Jaket dipakai biar hangat.<br><br>";
    } else {
        echo "Jaket tidak dipakai.<br><br>";
    }
} elseif ($jenis == "kaos") {
    $keg = "santai";
    if ($keg == "santai") {
        echo "Kaos dipakai.<br><br>";
    } else {
        echo "Kaos juga bisa dipakai.<br><br>";
    }
} else {
    echo "Jenis baju tidak dikenali.<br><br>";
}

// 6. Syarat DAN
$kondisi = "bersih";
$kegiatan2 = "acara penting";
echo "6. Menggunakan syarat DAN <br>";

if ($kondisi == "bersih" && $kegiatan2 == "acara penting") {
    echo "Dipakai ke acara penting.<br><br>";
} elseif ($kondisi == "bersih" && $kegiatan2 == "santai") {
    echo "Tetap bisa dipakai santai.<br><br>";
}

// 7. Syarat ATAU
$kegiatan3 = "olahraga";
echo "7. Menggunakan syarat ATAU <br>";

if ($kegiatan3 == "olahraga" || $kegiatan3 == "santai") {
    echo "Pakai kaos atau baju olahraga.<br><br>";
} elseif ($kegiatan3 == "sekolah" || $kegiatan3 == "upacara") {
    echo "Pakai seragam sekolah.<br><br>";
}

?>