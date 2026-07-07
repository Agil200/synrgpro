<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'office') { header("Location: login.php"); exit; }

$csv_url = "https://docs.google.com/spreadsheets/d/110H1XSrSOyj_PjphSlruUv3B5EVHVXNgOSoP0ZVVO84/export?format=csv&gid=2129255501";

// Ambil tanggal filter dari input user
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');

$data_final = [];
if (($handle = @fopen($csv_url, "r")) !== FALSE) {
    fgetcsv($handle); 
    while (($row = fgetcsv($handle)) !== FALSE) {
        $tgl_raw = $row[3] ?? ''; 
        $timestamp = strtotime(str_replace('/', '-', $tgl_raw));
        
        if ($timestamp >= strtotime($tgl_awal) && $timestamp <= strtotime($tgl_akhir)) {
            $data_final[] = [
                'nrp' => $row[5] ?? '-', 'nama' => $row[6] ?? '-',
                'jab' => $row[4] ?? '-', 'tgl_in' => $tgl_raw,
                'tgl_out' => $row[10] ?? '-', 'rute' => $row[11] ?? '-'
            ];
        }
    }
    fclose($handle);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Office - Filter Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .custom-table { border-collapse: separate; border-spacing: 0; }
        .custom-table th { background: #1e40af; color: white; padding: 12px; }
        .custom-table td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
    </style>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Filter Data Roster</h2>
        
        <form method="GET" class="flex gap-4 mb-6 items-end bg-gray-100 p-4 rounded-lg">
            <div>
                <label class="block text-sm font-bold">Dari:</label>
                <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-bold">Sampai:</label>
                <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="p-2 border rounded">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Filter</button>
        </form>

        <table class="w-full custom-table">
            <thead>
                <tr><th>NRP</th><th>Nama</th><th>Jabatan</th><th>Tgl In</th><th>Tgl Out</th><th>Rute</th></tr>
            </thead>
            <tbody>
                <?php foreach($data_final as $d): ?>
                <tr class="hover:bg-blue-50">
                    <td><?= $d['nrp'] ?></td><td class="font-bold"><?= $d['nama'] ?></td>
                    <td><?= $d['jab'] ?></td><td><?= $d['tgl_in'] ?></td>
                    <td><?= $d['tgl_out'] ?></td><td><?= $d['rute'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>