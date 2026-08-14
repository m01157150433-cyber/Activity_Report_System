<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_sekolah_" . date("Ymd") . ".xls");

require_once __DIR__ . '/includes/db.php';
$conn = db_connect();

// Bina penapis
$where = [];
if (!empty($_GET['tahun'])) {
    $tahun = $conn->real_escape_string($_GET['tahun']);
    $where[] = "tahun = '$tahun'";
}
if (!empty($_GET['kategori'])) {
    $kategori = $conn->real_escape_string($_GET['kategori']);
    $where[] = "kategori LIKE '%$kategori%'";
}
$where_sql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$result = $conn->query("SELECT * FROM laporan_sekolah $where_sql ORDER BY tarikh_hantar DESC");

echo "<table border='1'>";
echo "<tr>
<th>Tarikh</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Peserta</th>
<th>Objektif</th>
<th>Kandungan</th>
<th>Tindakan</th>
<th>Senarai Pelajar</th>
<th>Tarikh Hantar</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['tarikh_aktiviti']}</td>";
    echo "<td>{$row['tahun']}</td>";
    echo "<td>{$row['kategori']}</td>";
    echo "<td>{$row['peserta']}</td>";
    echo "<td>" . htmlspecialchars($row['objektif']) . "</td>";
    echo "<td>" . htmlspecialchars($row['kandungan']) . "</td>";
    echo "<td>" . htmlspecialchars($row['tindakan']) . "</td>";
    echo "<td>" . htmlspecialchars($row['senarai_pelajar']) . "</td>";
    echo "<td>{$row['tarikh_hantar']}</td>";
    echo "</tr>";
}
echo "</table>";
$conn->close();
?>
