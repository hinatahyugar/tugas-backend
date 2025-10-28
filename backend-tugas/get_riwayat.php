<?php
header("Content-Type: application/json");

$servername = "sql302.infinityfree.com";
$username = "if0_40247966"; // default XAMPP
$password = "lapelangko";
$dbname = "if0_40247966_tugas_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  echo json_encode([]);
  exit;
}

$sql = "SELECT nama, file_link, status, uploaded_at FROM riwayat_upload ORDER BY uploaded_at DESC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>
