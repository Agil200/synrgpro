<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'super') { header("Location: login.php"); exit; }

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
    <title>Super Admin - SYNSPRO Dashboard</title>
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
            <p class="text-xs text-slate-400 mt-1">Master Control</p>
        </div>
        <nav class="flex-1 py-4 overflow-y-auto">
            <div class="px-6 mb-2"><p class="text-[10px] font-bold text-slate-500 tracking-widest uppercase">Main Menu</p></div>
            <a href="#" class="flex items-center px-6 py-3 bg-[#452233] border-l-4 border-red-600 text-white">
                <i class="fa-solid fa-user-shield w-6 text-red-500"></i><span class="font-bold text-sm">Super Admin</span>
            </a>
        </nav>
        <div class="p-4 bg-[#141b2d]">
            <a href="logout.php" class="flex items-center px-4 py-2 text-red-400 hover:text-red-300 transition">
                <i class="fa-solid fa-right-from-bracket w-6 text-lg"></i><span class="text-sm font-bold">Sign Out</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="bg-white h-[60px] flex items-center justify-between px-6 border-b-2 border-red-600 shadow-sm z-10 flex-shrink-0">
            <span class="font-bold text-sm text-gray-800">Master Control: <?= $_SESSION['nama']; ?></span>
            <span class="bg-red-700 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-sm"><?= $tanggal_sekarang; ?></span>
        </header>

        <div class="p-6 overflow-y-auto flex-1">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Sistem & Log Aktivitas</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-slate-800 text-white rounded-xl p-5 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase">Total Akun Aktif</p>
                    <p class="text-4xl font-extrabold mt-2">1,204</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                    <p class="text-xs font-bold text-slate-500 uppercase">MPE Online</p>
                    <p class="text-3xl font-extrabold text-blue-600 mt-2">3</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                    <p class="text-xs font-bold text-slate-500 uppercase">ODP Online</p>
                    <p class="text-3xl font-extrabold text-yellow-500 mt-2">5</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                    <p class="text-xs font-bold text-slate-500 uppercase">System Error</p>
                    <p class="text-3xl font-extrabold text-red-500 mt-2">0</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b bg-slate-50"><h3 class="font-bold text-gray-700 text-sm uppercase">Audit Trail / Log Sistem</h3></div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-gray-600 text-xs uppercase font-bold">
                        <tr><th class="py-3 px-4">Waktu</th><th class="py-3 px-4">Pengguna</th><th class="py-3 px-4">Role</th><th class="py-3 px-4">Aksi / Modul</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 text-slate-500">10:45:12 WIB</td><td class="py-3 px-4 font-semibold">Admin Office 1</td>
                            <td class="py-3 px-4"><span class="bg-gray-200 px-2 py-1 rounded text-xs font-bold uppercase">Office</span></td>
                            <td class="py-3 px-4">Memperbarui status kapasitas kamar Mess C-12.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>