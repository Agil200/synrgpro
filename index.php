<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYNRGPRO PPA - Landing Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <nav class="bg-white shadow-md p-4 fixed w-full z-10 top-0">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-900">SYNRGPRO<span class="text-yellow-500">PPA</span></h1>
            <ul class="flex space-x-6 font-semibold">
                <li><a href="#beranda" class="hover:text-blue-600">Beranda</a></li>
                <li><a href="#tentang" class="hover:text-blue-600">Tentang</a></li>
                <li><a href="#kontak" class="hover:text-blue-600">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <section id="beranda" class="pt-28 pb-20 px-4 text-center max-w-4xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">Solusi Sinergi Produksi Terpadu</h2>
        <p class="text-lg text-slate-600 mb-8">Tingkatkan efisiensi dan pantau operasional dengan presisi tinggi melalui platform SYNRGPRO PPA.</p>
        <a href="#kontak" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition">Hubungi Kami</a>
    </section>

    <section id="tentang" class="bg-white py-16 px-4">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8 items-center">
            <div class="bg-slate-200 h-64 rounded-xl flex items-center justify-center">
                <span class="text-slate-500">[ Tempatkan Gambar/Ilustrasi dari Figma di sini ]</span>
            </div>
            <div>
                <h3 class="text-3xl font-bold text-slate-800 mb-4">Mengapa Memilih Kami?</h3>
                <p class="text-slate-600 mb-4">Sistem kami dirancang untuk mendukung operasional lapangan dan administrasi secara real-time. Memastikan setiap data terkelola dengan aman dan akurat.</p>
                <ul class="list-disc list-inside text-slate-600 space-y-2">
                    <li>Pemantauan Data Terpusat</li>
                    <li>Keamanan Infrastruktur IT</li>
                    <li>Dukungan Teknis Profesional</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-16 px-4 max-w-3xl mx-auto">
        <div class="bg-white p-8 rounded-xl shadow-lg border border-slate-100">
            <h3 class="text-2xl font-bold text-center mb-6">Mulai Sinergi Bersama Kami</h3>
            
            <form action="proses.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="nama" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email atau Kontak</label>
                    <input type="email" name="email" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Pesan / Keperluan</label>
                    <textarea name="pesan" rows="4" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-yellow-500 text-slate-900 font-bold py-3 rounded-lg hover:bg-yellow-400 transition">Kirim Pesan</button>
            </form>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 py-6 text-center">
        <p>&copy; 2026 SYNRGPRO PPA. All rights reserved.</p>
    </footer>

</body>
</html>