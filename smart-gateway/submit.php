<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data || !isset($data['nama']) || !isset($data['poli']) || !isset($data['bpjs'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON format. Required: nama, poli, bpjs']);
    exit;
}

$nama = trim($data['nama']);
$poli = trim($data['poli']);
$status_bpjs = $data['bpjs'] ? 'Ya' : 'Tidak';
$estimasi = 'Menunggu';
$status_hadir = 'Belum';

require 'config.php';
$stmt = $mysqli->prepare('INSERT INTO antrean (nama, poli, status_bpjs, estimasi, status_hadir) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('sssss', $nama, $poli, $status_bpjs, $estimasi, $status_hadir);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal menyimpan antrean']);
}
$stmt->close();
$mysqli->close();
