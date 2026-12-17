<?php
header('Content-Type: application/json');
function jawab($kode, $pesan) {
 http_response_code($kode);
 echo json_encode(['status' => $pesan]);
 exit;
}
try {
 require 'koneksi.php';
 if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 jawab(405, 'Gunakan POST');
 }
 if (!hash_equals(API_KEY, $_SERVER['HTTP_X_API_KEY'] ?? '')) {
 jawab(401, 'Kunci salah');
 }
 $data = json_decode(file_get_contents('php://input'), true);
 $t = $data['temperature'] ?? null;
 $h = $data['humidity'] ?? null;
 if ((!is_int($t) && !is_float($t)) ||
  (!is_int($h) && !is_float($h)) ||
 $t < -40 || $t > 80 || $h < 0 || $h > 100) {
 jawab(422, 'Data tidak valid');
 }
 $stmt = $db->prepare(
 'INSERT INTO readings (temperature, humidity) VALUES (?, ?)');
 $stmt->bind_param('dd', $t, $h);
 $stmt->execute();
 jawab(201, 'ok');
} catch (Throwable $e) {
 jawab(503, 'Layanan database bermasalah');
}
