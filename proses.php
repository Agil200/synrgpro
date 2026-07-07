<?php
// Cek apakah ada data yang dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil dan membersihkan data dari form
    $nama = htmlspecialchars(trim($_POST["nama"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $pesan = htmlspecialchars(trim($_POST["pesan"]));

    // Validasi sederhana
    if (empty($nama) || empty($email) || empty($pesan)) {
        echo "<script>alert('Semua form wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // --- SKENARIO PENGGUNAAN ---
    // Di aplikasi nyata, bagian ini digunakan untuk menyimpan data ke Database (MySQL)
    // atau mengirimkannya via SMTP Email. 
    // Untuk tahap ini, kita buat simulasi berhasil dan tampilkan hasilnya.

    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pesan Diterima</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-50 h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full text-center border border-green-200">
            <h2 class="text-2xl font-bold text-green-600 mb-4">Pesan Berhasil Dikirim!</h2>
            <p class="text-slate-600 mb-2">Terima kasih, <strong><?= $nama ?></strong>.</p>
            <p class="text-slate-600 mb-6">Kami akan segera menghubungi Anda melalui email <strong><?= $email ?></strong>.</p>
            <a href="index.php" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">Kembali ke Beranda</a>
        </div>
    </body>
    </html>
    <?php

} else {
    // Jika file ini diakses langsung tanpa lewat form, tendang kembali ke index
    header("Location: index.php");
    exit;
}
?>