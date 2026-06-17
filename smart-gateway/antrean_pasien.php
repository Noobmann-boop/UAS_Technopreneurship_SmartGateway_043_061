<?php
require 'config.php';
$id_pasien = isset($_GET['id_pasien']) ? intval($_GET['id_pasien']) : 0;
if ($id_pasien <= 0) {
    http_response_code(400);
    echo 'ID pasien tidak valid.';
    exit;
}

$stmt = $mysqli->prepare('SELECT * FROM antrean WHERE id = ?');
$stmt->bind_param('i', $id_pasien);
$stmt->execute();
$result = $stmt->get_result();
$pasien = $result->fetch_assoc();
$stmt->close();

if (!$pasien) {
    http_response_code(404);
    echo 'Data pasien tidak ditemukan.';
    exit;
}

$stmt2 = $mysqli->prepare(
    'SELECT COUNT(*) AS posisi
     FROM antrean
     WHERE poli = ?
       AND DATE(waktu_checkin) = CURDATE()
       AND waktu_checkin <= ?'
);
$stmt2->bind_param('ss', $pasien['poli'], $pasien['waktu_checkin']);
$stmt2->execute();
$result2 = $stmt2->get_result();
$pos = $result2->fetch_assoc();
$stmt2->close();

$posisi = intval($pos['posisi']);
$estimasi_menit = max(0, ($posisi - 1) * 10);
$estimasi_text = $estimasi_menit . ' menit';
$waktu_checkin = date('d M Y H:i', strtotime($pasien['waktu_checkin']));

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Status Antrean Pasien</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="text-center mb-4">
      <h1 class="h3">Status Antrean Pasien</h1>
      <p class="text-muted">Data check-in Puskesmas hari ini untuk poli <strong><?= htmlspecialchars($pasien['poli']) ?></strong></p>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Detail Pasien</h2>
        <dl class="row">
          <dt class="col-5">Nama</dt>
          <dd class="col-7"><?= htmlspecialchars($pasien['nama']) ?></dd>

          <dt class="col-5">Poli</dt>
          <dd class="col-7"><?= htmlspecialchars($pasien['poli']) ?></dd>

          <dt class="col-5">Status BPJS</dt>
          <dd class="col-7"><?= htmlspecialchars($pasien['status_bpjs']) ?></dd>

          <dt class="col-5">Waktu Check-in</dt>
          <dd class="col-7"><?= htmlspecialchars($waktu_checkin) ?></dd>
        </dl>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <div class="card border-primary h-100 shadow-sm">
          <div class="card-body">
            <h3 class="card-title h5">Antrean Nomor</h3>
            <p class="display-6 mb-0"><?= $posisi ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card border-success h-100 shadow-sm">
          <div class="card-body">
            <h3 class="card-title h5">Estimasi Tunggu</h3>
            <p class="display-6 mb-0"><?= $estimasi_text ?></p>
            <p class="text-muted small mb-0">(Perkiraan berdasarkan 10 menit per orang)</p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4 text-center">
      <a href="scanner.html" class="btn btn-primary me-2">Kembali Scanner</a>
      <a href="admin.php" class="btn btn-secondary">Lihat Dashboard Admin</a>
    </div>
  </div>
</body>
</html>
