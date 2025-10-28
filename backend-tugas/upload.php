<?php
$servername = "sql302.infinityfree.com";
$username = "if0_40247966"; // default XAMPP
$password = "lapelangko";
$dbname = "if0_40247966_tugas_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die(json_encode(["error" => "Database connection failed"]));
}

$data = json_decode(file_get_contents("php://input"), true);
$nama = $conn->real_escape_string($data["nama"]);
$link = $conn->real_escape_string($data["file_link"]);

$sql = "INSERT INTO riwayat_upload (nama, file_link) VALUES ('$nama', '$link')";
if ($conn->query($sql) === TRUE) {
  echo json_encode(["success" => true]);
} else {
  echo json_encode(["error" => $conn->error]);
}
$conn->close();
?>
