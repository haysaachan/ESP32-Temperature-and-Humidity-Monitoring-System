<?php
require 'koneksi.php';
if (isset($_GET['csv'])) {
 header('Content-Type: text/csv; charset=utf-8');
 header('Content-Disposition: attachment; filename="riwayat.csv"');
 $out = fopen('php://output', 'w');
 fputcsv($out, ['Waktu WITA', 'Suhu (C)', 'Kelembapan (%)']);
 $rows = $db->query('SELECT recorded, temperature, humidity
 FROM readings ORDER BY id DESC');
 while ($row = $rows->fetch_assoc()) {
 fputcsv($out, $row);
 }
 fclose($out);
 exit;
}
$rows = $db->query('SELECT * FROM readings ORDER BY id DESC LIMIT 20');
$data = $rows->fetch_all(MYSQLI_ASSOC);
$last = $data[0] ?? null;
function e($v) {
 return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>

<!doctype html>
<html lang="id">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Web IoT</title>
 <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
 <h1>Web IoT</h1>
 <p>Monitoring suhu dan kelembapan</p>
 <div class="row mb-3">
 <div class="col-sm-6"><div class="border rounded p-3">
 Suhu terakhir
 <h2><?= e($last['temperature'] ?? '-') ?> &deg;C</h2>
 </div></div>
 <div class="col-sm-6"><div class="border rounded p-3">
 Kelembapan terakhir
 <h2><?= e($last['humidity'] ?? '-') ?> %</h2>
 </div></div>
 </div>
 <p>Waktu terakhir (WITA): <?= e($last['recorded'] ?? '-') ?></p>
 <a class="btn btn-primary" href="?csv=1">Unduh CSV</a>
 <h2 class="mt-4">Riwayat (20 data terakhir)</h2>
 <div class="table-responsive">
 <table class="table table-bordered">
 <tr><th>Waktu WITA</th><th>Suhu (&deg;C)</th><th>RH (%)</th></tr>
 <?php foreach ($data as $row): ?>
 <tr>
 <td><?= e($row['recorded']) ?></td>
 <td><?= e($row['temperature']) ?></td>
 <td><?= e($row['humidity']) ?></td>
 </tr>
 <?php endforeach; ?>
 </table></div>
 <?php if (!$last): ?><p>Belum ada data.</p><?php endif; ?>
 <script>
 setTimeout(() => location.reload(), 30000);
 </script>
</body>
</html>