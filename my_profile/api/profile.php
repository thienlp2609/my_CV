<?php
// api/profile.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$sql = "SELECT full_name, title, bio, email, phone FROM profile ORDER BY id ASC LIMIT 1";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
  $row = $res->fetch_assoc();
  echo json_encode($row, JSON_UNESCAPED_UNICODE);
} else {
  echo json_encode(null);
}

$conn->close();
