<?php

require_once 'MahasiswaTI.php';
require_once 'MahasiswaSI.php';
require_once 'Dosen.php';

$dataMahasiswa = [

    new MahasiswaTI(
        'Budi',
        20,
        'Denpasar',
        '22001',
        90,
        85,
        95,
        'PHP'
    ),

    new MahasiswaTI(
        'Andi',
        21,
        'Badung',
        '22002',
        70,
        75,
        80,
        'Laravel'
    ),

    new MahasiswaSI(
        'Sinta',
        20,
        'Tabanan',
        '22003',
        88,
        92,
        90,
        'Figma'
    ),

    new MahasiswaSI(
        'Rina',
        19,
        'Gianyar',
        '22004',
        50,
        60,
        55,
        'Draw.io'
    )
];

usort($dataMahasiswa, function ($a, $b) {
    return $b->hitungNilaiAkhir() <=> $a->hitungNilaiAkhir();
});

echo "<h1>DATA MAHASISWA</h1>";

$ranking = 1;

foreach ($dataMahasiswa as $mhs) {

    echo "<hr>";

    echo "<h3>Ranking #{$ranking}</h3>";

    echo $mhs->infoOrang();
    echo $mhs->infoMahasiswa();
    echo $mhs->skill() . "<br>";

    $ranking++;
}

$totalNilai = 0;
$totalLulus = 0;

foreach ($dataMahasiswa as $mhs) {

    $totalNilai += $mhs->hitungNilaiAkhir();

    if ($mhs->getStatus() == 'LULUS') {
        $totalLulus++;
    }
}

$rataRata = $totalNilai / count($dataMahasiswa);

echo "<hr>";
echo "<h2>STATISTIK</h2>";

echo "Jumlah Mahasiswa : " . count($dataMahasiswa) . "<br>";
echo "Jumlah Lulus : {$totalLulus}<br>";
echo "Rata-rata Nilai : " . number_format($rataRata, 2);

echo "<hr>";
echo "<h1>DATA DOSEN</h1>";

$dosen = new Dosen(
    'Pak Made',
    45,
    'Denpasar',
    'D001',
    'Pemrograman Web'
);

echo $dosen->infoOrang();
echo $dosen->infoDosen();
