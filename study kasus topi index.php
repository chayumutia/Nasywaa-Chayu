<?php

// 1
$hujan = true;
echo "1. Hanya satu kondisi positif<br>";
if ($hujan) {
    echo "Topiku akan basah.<br><br>";
}

// 2
$topi = "tidak kering";
echo "2. Hanya satu kondisi negatif<br>";
if ($topi != "kering") {
    echo "Aku menjemur topiku terlebih dahulu.<br><br>";
}

// 3
$kondisi = "kotor";
echo "3. Dua kondisi<br>";
if ($kondisi == "kotor") {
    echo "Topiku akan aku cuci.<br><br>";
} else {
    echo "Topiku akan aku pakai.<br><br>";
}

// 4
$kondisi2 = "berdebu";
echo "4. Lebih dari 2 kondisi<br>";

if ($kondisi2 == "sangat kotor berlumpur") {
    echo "Perlu dicuci deep clean dan disikat khusus.<br><br>";
} elseif ($kondisi2 == "kotor minyak") {
    echo "Perlu cairan pembersih khusus.<br><br>";
} elseif ($kondisi2 == "kotor biasa") {
    echo "Cukup dicuci standar.<br><br>";
} elseif ($kondisi2 == "berdebu") {
    echo "Cukup dilap atau disikat ringan.<br><br>";
} elseif ($kondisi2 == "bersih") {
    echo "Tidak perlu dicuci.<br><br>";
} else {
    echo "Perlu pengecekan manual.<br><br>";
}

// 5
$jenis = "topi kain";
$kotor = "sedang";
echo "5. Kondisi bersarang<br>";

if ($jenis == "topi kain") {
    if ($kotor == "berat") {
        echo "Dicuci dan direndam terlebih dahulu.<br><br>";
    } elseif ($kotor == "sedang") {
        echo "Dicuci dengan sabun khusus kain.<br><br>";
    } elseif ($kotor == "ringan") {
        echo "Cukup disikat atau dilap.<br><br>";
    }
} elseif ($jenis == "topi kulit") {
    if ($kotor == "berat") {
        echo "Perlu pembersih kulit khusus.<br><br>";
    } elseif ($kotor == "sedang") {
        echo "Dibersihkan dengan leather cleaner.<br><br>";
    } elseif ($kotor == "ringan") {
        echo "Cukup dilap kain microfiber.<br><br>";
    }
}

// 6
$aktivitas = "olahraga";
$cuaca = "panas";
echo "6. Menggunakan syarat DAN<br>";

if ($aktivitas == "olahraga" && $cuaca == "panas") {
    echo "Memakai topi olahraga.<br><br>";
} elseif ($aktivitas == "bepergian" && $cuaca == "panas") {
    echo "Memakai topi lebar.<br><br>";
} elseif ($aktivitas == "santai" && $cuaca == "cerah") {
    echo "Memakai topi kasual.<br><br>";
} else {
    echo "Topi disesuaikan kebutuhan.<br><br>";
}

// 7
$tempat = "luar";
$kegiatan = "olahraga";
echo "7. Menggunakan syarat ATAU<br>";

if (($tempat == "luar" && $kegiatan == "olahraga") || ($tempat == "luar" && $kegiatan == "jalan-jalan")) {
    echo "Topi dipakai untuk melindungi dari panas.<br><br>";
} elseif (($tempat == "dalam" && $kegiatan == "santai") || ($tempat == "dalam" && $kegiatan == "istirahat")) {
    echo "Topi tidak perlu dipakai.<br><br>";
} else {
    echo "Disesuaikan dengan kebutuhan.<br><br>";
}

?>