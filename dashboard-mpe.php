<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'mpe') { header("Location: login.php"); exit; }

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
    <title>MPE - SYNSPRO Dashboard</title>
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

    <!-- SIDEBAR -->
    <aside class="w-[260px] bg-[#1a2235] text-white flex flex-col h-full flex-shrink-0 relative z-20">
        <div class="px-6 pt-6 pb-4 border-b border-gray-700">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-red-600 rounded-full w-8 h-8 flex items-center justify-center font-bold text-lg">P</div>
                <span class="font-bold text-sm tracking-wide">PUTRA PERKASA ABADI</span>
            </div>
            <h1 class="text-xl font-bold tracking-wider">SYNSPRO</h1>
            <p class="text-xs text-slate-400 mt-1">Mine Permit Evaluator</p>
        </div>
        <nav class="flex-1 py-4 overflow-y-auto">
            <div class="px-6 mb-2"><p class="text-[10px] font-bold text-slate-500 tracking-widest uppercase">Main Menu</p></div>
            <a href="#" class="flex items-center px-6 py-3 bg-[#452233] border-l-4 border-red-600 text-white">
                <i class="fa-solid fa-id-badge w-6 text-red-500"></i><span class="font-bold text-sm">Dashboard MPE</span>
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-slate-400 hover:bg-[#252f48] hover:text-white transition">
                <i class="fa-solid fa-file-signature w-6"></i><span class="text-sm font-medium">Validasi Dokumen</span>
            </a>
        </nav>
        <div class="p-4 bg-[#141b2d]">
            <a href="logout.php" class="flex items-center px-4 py-2 text-red-400 hover:text-red-300 transition">
                <i class="fa-solid fa-right-from-bracket w-6 text-lg"></i><span class="text-sm font-bold">Sign Out</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-[60px] flex items-center justify-between px-6 border-b-2 border-red-600 shadow-sm z-10 flex-shrink-0">
            <div class="flex items-center gap-3">
                <span class="font-bold text-sm text-gray-800">Evaluator: <?= $_SESSION['nama']; ?></span>
            </div>
            <span class="bg-red-700 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-sm"><?= $tanggal_sekarang; ?></span>
        </header>

        <div class="p-6 overflow-y-auto flex-1">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Antrean Penerbitan & Evaluasi</h2>
            
            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-blue-500 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-slate-400 uppercase">Permohonan Baru</p><p class="text-3xl font-extrabold text-blue-600">24</p></div>
                    <i class="fa-solid fa-file-circle-plus text-blue-100 text-4xl"></i>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-yellow-500 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-slate-400 uppercase">Antrean Cetak ID</p><p class="text-3xl font-extrabold text-yellow-500">12</p></div>
                    <i class="fa-solid fa-print text-yellow-100 text-4xl"></i>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-red-500 flex justify-between items-center">
                    <div><p class="text-xs font-bold text-slate-400 uppercase">SIMPER Diblokir</p><p class="text-3xl font-extrabold text-red-500">3</p></div>
                    <i class="fa-solid fa-ban text-red-100 text-4xl"></i>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b bg-slate-50"><h3 class="font-bold text-gray-700 text-sm uppercase">Daftar Antrean Validasi</h3></div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-gray-600 text-xs uppercase font-bold">
                        <tr><th class="py-3 px-4">Nama Personil</th><th class="py-3 px-4">Perusahaan</th><th class="py-3 px-4">Jenis Izin</th><th class="py-3 px-4">Status Dokumen</th><th class="py-3 px-4">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold">Ragiel Abiul Pratama</td><td class="py-3 px-4">PT Allantara Perdana</td><td class="py-3 px-4">A2B - PC 200</td>
                            <td class="py-3 px-4"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Menunggu Verifikasi</span></td>
                            <td class="py-3 px-4"><button class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold">Proses</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>