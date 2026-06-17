<?php
require 'config.php';

// Ambil data dari json
$input = json_decode(file_get_contents('php://input'), true);
$nama = $input['nama'];
$poli = $input['poli'];
$bpjs = $input['bpjs']; // 0 atau 1

// Hitung posisi antrean
$stmtPos = $mysqli->prepare(
    'SELECT COUNT(*) AS jumlah 
     FROM antrean 
     WHERE poli = ? AND DATE(waktu_checkin) = CURDATE()'
);
$stmtPos->bind_param('s', $poli);
$stmtPos->execute();
$resultPos = $stmtPos->get_result();
$rowPos = $resultPos->fetch_assoc();
$posisi = $rowPos['jumlah'] + 1;
$stmtPos->close();

// Hitung estimasi dalam menit (10 menit per orang)
$estimasi_menit = ($posisi - 1) * 10;

// Insert ke database termasuk estimasi
$stmt = $mysqli->prepare(
    'INSERT INTO antrean (nama, poli, status_bpjs, waktu_checkin, estimasi, status_hadir) 
     VALUES (?, ?, ?, NOW(), ?, "Belum")'
);
$statusBpjs = $bpjs ? 'Ya' : 'Tidak';
$stmt->bind_param('sssi', $nama, $poli, $statusBpjs, $estimasi_menit);
$stmt->execute();
$id_pasien = $stmt->insert_id;
$stmt->close();

// Response
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'id' => $id_pasien,
    'posisi' => $posisi,
    'estimasi' => $estimasi_menit
]);
?>