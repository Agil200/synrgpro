<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil data users dari database
$query_users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
$total_users = mysqli_num_rows($query_users);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SYNRGYPRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .pie-chart {
            background: conic-gradient(#1d4ed8 0% 45%, #ef4444 45% 65%, #eab308 65% 100%);
            border-radius: 50%;
            position: relative;
        }
        .pie-chart::after {
            content: ""; position: absolute; top: 25%; left: 25%; width: 50%; height: 50%; background-color: white; border-radius: 50%;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 h-screen overflow-hidden flex">

    <aside class="w-64 bg-[#1e293b] text-white flex flex-col h-full flex-shrink-0">
        <div class="h-16 flex items-center px-6 bg-[#0f172a]">
            <i class="fa-solid fa-bolt text-yellow-500 text-xl mr-2"></i>
            <span class="font-bold text-lg tracking-wide">SYNRGY<span class="font-light">PRO</span></span>
        </div>
        <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
            <a href="#" class="flex items-center px-6 py-3 bg-[#334155] border-l-4 border-yellow-500 text-white">
                <i class="fa-solid fa-border-all w-6"></i>
                <span class="font-medium text-sm ml-3">Dashboard</span>
            </a>
            <a href="#" class="flex items-center px-6 py-3 text-gray-400 hover:bg-[#334155] hover:text-white transition">
                <i class="fa-solid fa-users-gear w-6"></i>
                <span class="text-sm ml-3">Manpower Monitoring</span>
            </a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-red-500 hover:text-white transition mt-auto border-t border-gray-700">
                <i class="fa-solid fa-right-from-bracket w-6"></i>
                <span class="text-sm ml-3 font-bold">Sign Out</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full bg-[#f8fafc]">
        
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 flex-shrink-0 z-10">
            <div class="relative w-96">
                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" placeholder="Global Search" class="w-full bg-gray-100 pl-10 pr-4 py-2 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="bg-blue-600 text-white rounded-full w-9 h-9 flex items-center justify-center font-bold">
                    <?= substr($_SESSION['nama'], 0, 1); ?>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-700 leading-none uppercase"><?= $_SESSION['nama']; ?></p>
                    <p class="text-xs text-green-500">● Active Admin</p>
                </div>
            </div>
        </header>

        <div class="p-8 overflow-y-auto flex-1">
            <h2 class="text-xl font-bold text-gray-800 uppercase mb-6">Pemetaan Kebutuhan - Administrator</h2>

            <div class="grid grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-yellow-100 text-yellow-600 p-3 rounded-lg"><i class="fa-solid fa-users text-xl"></i></div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Total Akun</p>
                            <p class="text-2xl font-bold text-gray-800"><?= $total_users; ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl border-2 border-yellow-400 shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-yellow-500 text-white p-3 rounded-lg"><i class="fa-solid fa-circle-xmark text-xl"></i></div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase">Active Issues</p>
                            <p class="text-2xl font-bold text-gray-800">22</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="bg-yellow-100 text-yellow-500 p-3 rounded-lg"><i class="fa-solid fa-triangle-exclamation text-xl"></i></div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase">MCU Warning (H-30)</p>
                        <p class="text-2xl font-bold text-gray-800">15</p>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="bg-yellow-100 text-yellow-500 p-3 rounded-lg"><i class="fa-solid fa-shield-halved text-xl"></i></div>
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase">Simper Warning (H-45)</p>
                        <p class="text-2xl font-bold text-gray-800">18</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-6">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm flex-1 overflow-hidden">
                    <div class="p-4 border-b">
                        <h3 class="font-bold text-gray-700 text-sm uppercase">User & Manpower List</h3>
                    </div>
                    <table class="w-full text-sm text-left">
                        <thead class="bg-orange-100 text-gray-700 text-xs uppercase font-bold">
                            <tr>
                                <th class="py-3 px-4">No.</th>
                                <th class="py-3 px-4">Employee Name</th>
                                <th class="py-3 px-4">Email Account</th>
                                <th class="py-3 px-4">Role</th>
                                <th class="py-3 px-4">Joined Date</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-600">
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($query_users)) : 
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4"><?= $no++; ?></td>
                                <td class="py-3 px-4 font-medium"><?= htmlspecialchars($row['nama']); ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['email']); ?></td>
                                <td class="py-3 px-4 uppercase text-xs font-bold"><?= htmlspecialchars($row['role']); ?></td>
                                <td class="py-3 px-4"><?= date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td class="py-3 px-4">
                                    <span class="bg-green-600 text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase">Active</span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="w-72 space-y-6">
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-gray-700 text-sm uppercase mb-3">Feature Requests</h3>
                        <textarea class="w-full border rounded-lg p-3 text-sm focus:outline-none focus:border-yellow-500 mb-3" rows="3" placeholder="Enter new feature or menu suggestion..."></textarea>
                        <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 rounded-lg text-sm transition">Submit Request</button>
                    </div>

                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-gray-700 text-sm uppercase mb-4 text-center">Problem Summary</h3>
                        <div class="flex justify-center mb-6">
                            <div class="pie-chart w-32 h-32"></div>
                        </div>
                        <div class="text-xs space-y-2 font-medium text-gray-600">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 bg-blue-700 rounded-sm"></span> Data Dispersion:</div>
                                <span>45%</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 bg-yellow-500 rounded-sm"></span> Limited Access:</div>
                                <span>35%</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 bg-red-500 rounded-sm"></span> Unmonitored:</div>
                                <span>20%</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>