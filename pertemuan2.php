<?php
$mahasiswa = [
 ['nama'=>'Andi','nilai'=>85],
 ['nama'=>'Budi','nilai'=>72],
 ['nama'=>'Citra','nilai'=>60]
];

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Nama</th><th>Nilai</th><th>Status</th></tr>";
foreach($mahasiswa as $m){
 $status = $m['nilai'] >= 75 ? 'Lulus' : 'Remedial';
 echo "<tr>
 <td>{$m['nama']}</td>
 <td>{$m['nilai']}</td>
 <td>$status</td>
 </tr>";
}
echo "</table>";
?>