<?php
include 'koneksi.php';

$notif = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role     = 'user'; // Registrasi mandiri otomatis menjadi 'user'

    // Enkripsi password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $notif = "<div class='p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-lg'>Email sudah terdaftar!</div>";
    } else {
        $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password_hashed', '$role')";
        if (mysqli_query($conn, $query)) {
            $notif = "<div class='p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-lg'>Registrasi sukses! Silakan <a href='login.php' class='font-bold underline'>Login</a></div>";
        } else {
            $notif = "<div class='p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-lg'>Gagal mendaftar.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - SYNRGPRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 h-screen flex items-center justify-center px-4">
    <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full border border-slate-200">
        <h2 class="text-3xl font-bold text-center text-blue-900 mb-2">SYNRGPRO</h2>
        <p class="text-slate-500 text-center mb-6 text-sm">Buat akun baru untuk mengakses dashboard</p>
        
        <?= $notif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" name="nama" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required class="mt-1 w-full p-3 border border-slate-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition shadow">Daftar Akun</button>
        </form>
        
        <p class="text-sm text-center text-slate-600 mt-6">Sudah punya akun? <a href="login.php" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a></p>
    </div>
</body>
</html>