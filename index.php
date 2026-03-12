<?php
include "Mahasiswa.php";

// Objek pertama (dari materi)
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2024.15696', 'Viyo Ardi F', 'Teknik Informatika');
print_r($mahasiswaTI->getData());

// Latihan 1 - Objek kedua
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A11.2024.7728', 'Atoy', 'Sistem Informasi');
print_r($mahasiswaSI->getData());

// Latihan 1 - Objek ketiga
$mahasiswaDKV = new Mahasiswa();
$mahasiswaDKV->setData('A11.2024.234872', 'Reza', 'Desain Komunikasi Visual');
print_r($mahasiswaDKV->getData());

echo "<br>";

// Latihan 2 - Menampilkan data menggunakan displayData()
$mahasiswaTI->displayData();
$mahasiswaSI->displayData();
$mahasiswaDKV->displayData();
