<?php
// ==========================================
// PENGAMBIL DATA DATABASE (REAL-TIME API) - UMRI
// ==========================================
include 'koneksi.php';

$query = "SELECT * FROM kegiatan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>