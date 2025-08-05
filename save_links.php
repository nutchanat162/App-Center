<?php
// save_links.php (ทำงานได้กับ XAMPP)

header('Content-Type: application/json');

// รับ input JSON
$data = json_decode(file_get_contents('php://input'), true);

// ตรวจว่า decode ได้
if ($data === null) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
  exit;
}

// เขียนไฟล์
$file = 'data.json';
if (file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
  echo json_encode(['status' => 'success']);
} else {
  http_response_code(500);
  echo json_encode(['status' => 'error', 'message' => 'Cannot write to file']);
}
