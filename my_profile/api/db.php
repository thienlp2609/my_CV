<?php
// api/db.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET');

$host = '127.0.0.1';   // dùng 127.0.0.1 để ép TCP, tránh socket mặc định
$user = 'root';
$pass = '';            // nếu bạn có đặt mật khẩu thì điền vào
$db   = 'my_profile_db';
$port = 3307;          // <— QUAN TRỌNG: MySQL của bạn chạy ở 3307

$conn = @new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
  http_response_code(500);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode([
    'error' => 'Không kết nối được Database',
    'detail' => $conn->connect_error
  ], JSON_UNESCAPED_UNICODE);
  exit;
}

$conn->set_charset('utf8mb4');
