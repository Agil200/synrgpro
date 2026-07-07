<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'odp') { header("Location: login.php"); exit; }

date_default_timezone_set('Asia/Jakarta');
$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$hari_ini = date('w');
$nama_hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
$tanggal_sekarang = $nama_hari[$hari_ini] . ', ' . date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin ODP - SYNSPRO Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fe; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

    <aside class="w-[260px] bg-[#1a2235] text-white flex flex-col h-full flex-shrink-0 relative z-20">
        <div class="px-6 pt-6 pb-4 border-b border-gray-700">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-red-600 rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg">P</div>
                <span class="font-bold text-sm tracking-wide">PUTRA PERKASA ABADI</span>
            </div>
            <h1 class="text-xl font-bold tracking-wider">SYNSPRO</h1>
            <p class="text-xs text-slate-400 mt-1">Operation & People Dev</p>
        </div>
        <nav class="flex-1 py-4 overflow-y-auto">
            <div class="px-6 mb-2"><p class="text-[10px] font-bold text-slate-500 tracking-widest uppercase">Main Menu</p></div>
            <a href="#" class="flex items-center px-6 py-3 bg-[#452233] border-l-4 border-red-600 text-white">
                <i class="fa-solid fa-chart-line w-6 text-red-500"></i><span class="font-bold text-sm ml-3">Dashboard ODP</span>
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-slate-400 hover:bg-[#252f48] hover:text-white transition">
                <i class="fa-solid fa-id-badge w-6"></i><span class="text-sm font-medium ml-3">Validasi SIMPER</span>
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-slate-400 hover:bg-[#252f48] hover:text-white transition">
                <i class="fa-solid fa-file-medical w-6"></i><span class="text-sm font-medium ml-3">Data MCU & BNN</span>
            </a>
        </nav>
        <div class="p-4 bg-[#141b2d]">
            <a href="logout.php" class="flex items-center px-4 py-2 text-red-400 hover:text-red-300 transition">
                <i class="fa-solid fa-right-from-bracket w-6 text-lg"></i><span class="text-sm font-bold ml-3">Sign Out</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-[60px] flex items-center justify-between px-6 border-b-2 border-red-600 shadow-sm z-10 flex-shrink-0">
            <span class="font-bold text-sm text-gray-800">Operation & People Dev: <?= $_SESSION['nama']; ?></span>
            <span class="bg-red-700 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-sm"><?= $tanggal_sekarang; ?></span>
        </header>

        <div class="p-6 overflow-y-auto flex-1">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Compliance, Medical & SIMPER Dashboard</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-blue-500">
                    <p class="text-xs font-bold text-slate-400 uppercase">Pengajuan SIMPER</p>
                    <p class="text-3xl font-extrabold text-blue-600 mt-1">14 <span class="text-sm font-normal text-slate-500">Menunggu</span></p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-yellow-400">
                    <p class="text-xs font-bold text-slate-400 uppercase">Warning MCU (H-30)</p>
                    <p class="text-3xl font-extrabold text-yellow-500 mt-1">42 <span class="text-sm font-normal text-slate-500">Personil</span></p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-red-500">
                    <p class="text-xs font-bold text-slate-400 uppercase">MCU / BNN Invalid</p>
                    <p class="text-3xl font-extrabold text-red-500 mt-1">5 <span class="text-sm font-normal text-slate-500">Cabut SIMPER</span></p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-green-500">
                    <p class="text-xs font-bold text-slate-400 uppercase">SIMPER Siap Cetak</p>
                    <p class="text-3xl font-extrabold text-green-600 mt-1">28 <span class="text-sm font-normal text-slate-500">Dokumen Lengkap</span></p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <div class="p-4 border-b bg-blue-50 flex justify-between items-center">
                    <h3 class="font-bold text-blue-800 text-sm uppercase"><i class="fa-solid fa-id-card-clip mr-2"></i>Antrean Validasi SIMPER & Medis</h3>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-gray-600 text-xs uppercase font-bold">
                        <tr>
                            <th class="py-3 px-4">Nama Personil</th>
                            <th class="py-3 px-4">Perusahaan / Dept</th>
                            <th class="py-3 px-4">Jenis Pengajuan</th>
                            <th class="py-3 px-4">Status MCU & BNN</th>
                            <th class="py-3 px-4">Aksi SIMPER</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold text-slate-800">Ragiel Abiul Pratama</td>
                            <td class="py-3 px-4">PT Allantara Perdana Nusantara<br><span class="text-xs text-slate-400">Admin Produksi</span></td>
                            <td class="py-3 px-4"><span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs font-bold">SIMPER Baru (LV)</span></td>
                            <td class="py-3 px-4">
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold uppercase mr-1">MCU Lolos</span>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold uppercase">BNN Negatif</span>
                            </td>
                            <td class="py-3 px-4">
                                <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-bold transition">Approve & Cetak</button>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold text-slate-800">Budi Santoso</td>
                            <td class="py-3 px-4">Subkon Produksi<br><span class="text-xs text-slate-400">Operator PC 200</span></td>
                            <td class="py-3 px-4"><span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">Perpanjangan</span></td>
                            <td class="py-3 px-4">
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[10px] font-bold uppercase mr-1">MCU Expired</span>
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-[10px] font-bold uppercase">BNN Pending</span>
                            </td>
                            <td class="py-3 px-4">
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded text-xs font-bold transition">Tahan / Tolak</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b bg-red-50 flex justify-between items-center">
                    <h3 class="font-bold text-red-700 text-sm uppercase"><i class="fa-solid fa-triangle-exclamation mr-2"></i>Warning System Matrix (Khusus Medis)</h3>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-gray-600 text-xs uppercase font-bold">
                        <tr>
                            <th class="py-3 px-4">Nama Personil</th>
                            <th class="py-3 px-4">Jabatan</th>
                            <th class="py-3 px-4">Tgl MCU Terakhir</th>
                            <th class="py-3 px-4">Status Compliance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold">Ahmad Yani</td>
                            <td class="py-3 px-4">Operator PC 1250</td>
                            <td class="py-3 px-4">12 Jan 2025</td>
                            <td class="py-3 px-4"><span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-bold uppercase shadow-sm">Expired - Stop Kerja</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</body>
</html>