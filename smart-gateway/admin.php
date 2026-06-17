<?php
// ========== HANDLING AJAX ==========
if (isset($_GET['json'])) {
    header('Content-Type: application/json');
    require 'config.php';
    $result = $mysqli->query('SELECT * FROM antrean ORDER BY id DESC');
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

// Update status hadir
if (isset($_POST['update_status'])) {
    header('Content-Type: application/json');
    require 'config.php';
    
    $id = (int)$_POST['id'];
    $status_hadir = $_POST['status_hadir'];
    
    $stmt = $mysqli->prepare("UPDATE antrean SET status_hadir = ? WHERE id = ?");
    $stmt->bind_param("si", $status_hadir, $id);
    
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

// Update estimasi manual
if (isset($_POST['update_estimasi'])) {
    header('Content-Type: application/json');
    require 'config.php';
    
    $id = (int)$_POST['id'];
    $estimasi = (int)$_POST['estimasi'];
    
    $stmt = $mysqli->prepare("UPDATE antrean SET estimasi = ? WHERE id = ?");
    $stmt->bind_param("ii", $estimasi, $id);
    
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Antrean</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        h1 { color: #333; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #007bff; color: white; }
        
        .btn { padding: 6px 12px; cursor: pointer; border: none; border-radius: 4px; font-size: 12px; }
        .btn-hadir { background: #28a745; color: white; }
        .btn-batal { background: #dc3545; color: white; }
        .btn-save { background: #007bdf; color: white; }
        .btn-refresh { background: #6c757d; color: white; margin-bottom: 15px; }
        
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .sudah { background: #d4edda; color: #155724; }
        .belum { background: #f8d7da; color: #721c24; }
        
        .estimasi { font-weight: bold; color: #007bff; }
        input.estimasi-input { width: 60px; padding: 4px; }
    </style>
</head>
<body>
    <h1>Admin Dashboard Antrean Puskesmas</h1>
    <button class="btn btn-refresh" onclick="loadQueue()">🔄 Refresh</button>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Poli</th>
                <th>BPJS</th>
                <th>Waktu Check-in</th>
                <th>Estimasi</th>
                <th>Hadir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="queueBody"></tbody>
    </table>

    <script>
        async function loadQueue() {
            const response = await fetch('admin.php?json=1');
            const data = await response.json();
            const tbody = document.getElementById('queueBody');
            tbody.innerHTML = '';
            
            if (!Array.isArray(data)) return;
            
            data.forEach((item, index) => {
                const btnHadir = item.status_hadir === 'Sudah' 
                    ? `<button class="btn btn-batal" onclick="updateStatus(${item.id}, 'Belum')">❌ Batal</button>`
                    : `<button class="btn btn-hadir" onclick="updateStatus(${item.id}, 'Sudah')">✅ Hadir</button>`;
                
                const waktu = item.waktu_checkin || '-';
                const estimasi = item.estimasi !== null ? item.estimasi + ' menit' : '-';
                
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${item.nama}</td>
                    <td>${item.poli}</td>
                    <td>${item.status_bpjs}</td>
                    <td>${waktu}</td>
                    <td>
                        <input type="number" class="estimasi-input" id="est-${item.id}" value="${item.estimasi || 0}" min="0" step="5">
                        <button class="btn btn-save" onclick="saveEstimasi(${item.id})">💾</button>
                    </td>
                    <td><span class="badge ${item.status_hadir === 'Sudah' ? 'sudah' : 'belum'}">${item.status_hadir}</span></td>
                    <td>${btnHadir}</td>
                `;
                tbody.appendChild(tr);
            });
        }
        
        async function updateStatus(id, status) {
            const response = await fetch('admin.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'update_status=1&id=' + id + '&status_hadir=' + status
            });
            const result = await response.json();
            if (result.success) loadQueue();
        }
        
        async function saveEstimasi(id) {
            const estimasi = document.getElementById('est-' + id).value;
            const response = await fetch('admin.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'update_estimasi=1&id=' + id + '&estimasi=' + estimasi
            });
            const result = await response.json();
            if (result.success) {
                alert('Estimasi diperbarui!');
                loadQueue();
            }
        }
        
        loadQueue();
        setInterval(loadQueue, 3000);
    </script>
</body>
</html>