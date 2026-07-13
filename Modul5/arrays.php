<?php
// Associative Array
$data_dosen = [
    "nama" => "Fiky Anggara, S.kom, M.kom",
    "nidn" => "1104129002",
    "matkul" => "Pemrograman Web"
];

echo "Dosen Pengampu: " . $data_dosen["nama"];
echo "<br><br>";

// Indexed Array
$teman_kelas = ["Clara", "Hani", "Almansurin", "Melda"];

// Menampilkan dengan foreach
foreach ($teman_kelas as $teman) {
    echo "Nama Teman: " . $teman . "<br>";
}
?>