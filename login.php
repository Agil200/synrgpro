<?php
session_start();
include 'koneksi.php';

// Jika sudah login, arahkan ke dashboard masing-masing
if (isset($_SESSION['login'])) {
    switch ($_SESSION['role']) {
        case 'mpe': header("Location: dashboard-mpe.php"); break;
        case 'super': header("Location: dashboard-super.php"); break;
        case 'office': header("Location: dashboard-office.php"); break;
        case 'odp': header("Location: dashboard-odp.php"); break;
        case 'instruktur': header("Location: dashboard-instruktur.php"); break;
        case 'admin': header("Location: dashboard-admin.php"); break;
        default: header("Location: dashboard-user.php"); break;
    }
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id']    = $row['id'];
            $_SESSION['nama']  = $row['nama'];
            $_SESSION['role']  = $row['role'];

            // Redirect berdasarkan hak akses (Role)
            switch ($row['role']) {
                case 'mpe': header("Location: dashboard-mpe.php"); break;
                case 'super': header("Location: dashboard-super.php"); break;
                case 'office': header("Location: dashboard-office.php"); break;
                case 'odp': header("Location: dashboard-odp.php"); break;
                case 'instruktur': header("Location: dashboard-instruktur.php"); break;
                case 'admin': header("Location: dashboard-admin.php"); break;
                default: header("Location: dashboard-user.php"); break;
            }
            exit;
        }
    }
    $error = "<div class='mb-4 p-3 text-sm text-red-700 bg-red-100 rounded-lg border border-red-200'>Email atau password Anda keliru!</div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SYNRGYPRO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Background image simulasi ruang kantor blur */
        body {
            background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center bg-gray-900 bg-opacity-60 backdrop-blur-sm">

    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="p-8 text-center">
            <h1 class="text-2xl font-bold text-blue-900 flex items-center justify-center gap-2 mb-2">
                <i class="fa-solid fa-bolt text-yellow-500"></i> SYNRGY<span class="text-gray-800">PRO</span>
            </h1>
            <p class="text-sm text-gray-500 mb-6">Production Monitoring</p>
            
            <h2 class="text-lg font-bold mb-1">Welcome to SYNRGYPRO</h2>
            <p class="text-sm text-gray-500 mb-6">Sign In to Your Account</p>

            <?= $error; ?>

            <form action="" method="POST" class="space-y-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" required placeholder="Email Address" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" required placeholder="Password" class="w-full pl-10 pr-10 py-2 border rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" class="mr-2 rounded text-blue-600 focus:ring-blue-500"> Remember Me
                    </label>
                    <a href="register.php" class="text-blue-600 hover:underline font-medium">Daftar Akun Baru</a>
                </div>
                <button type="submit" class="w-full bg-yellow-500 text-gray-900 font-bold py-2 rounded-lg hover:bg-yellow-400 transition shadow">
                    Sign In
                </button>
            </form>
        </div>
        <div class="bg-blue-900 text-center py-4 text-xs text-white">
            <p class="font-semibold">SYNRGYPRO V1.0</p>
            <p class="text-blue-300">Copyright &copy; 2026. All rights reserved.</p>
        </div>
    </div>

</body>
</html>