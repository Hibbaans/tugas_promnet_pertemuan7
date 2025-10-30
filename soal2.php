<?php
$mahasiswa = [
    ["Jaka", "22001", "Informatika"],
    ["Sinta", "22002", "Sistem Informasi"],
    ["Budi", "22003", "Teknik Komputer"]
];
echo "<strong>Data Mahasiswa</strong>";
echo '<table border="1" cellpadding="5" cellspacing="0">';
echo '<tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>';

$no = 1;
foreach ($mahasiswa as $mhs) {
    echo '<tr>';
    echo '<td>' . $no . '</td>';
    echo '<td>' . $mhs[0] . '</td>';
    echo '<td>' . $mhs[1] . '</td>';
    echo '<td>' . $mhs[2] . '</td>';
    echo '</tr>';
    $no++;
}

echo '</table>';
?>