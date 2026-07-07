<?php
include 'koneksi.php';

// Daftar 5 akun yang akan kita buat
$daftar_akun = [
    ['nama' => 'Admin MPE', 'email' => 'mpe@synrgpro.com', 'role' => 'mpe'],
    ['nama' => 'Super Admin', 'email' => 'super@synrgpro.com', 'role' => 'super'],
    ['nama' => 'Admin Office', 'email' => 'office@synrgpro.com', 'role' => 'office'],
    ['nama' => 'Admin ODP', 'email' => 'odp@synrgpro.com', 'role' => 'odp'],
    ['nama' => 'Instruktur Lapangan', 'email' => 'instruktur@synrgpro.com', 'role' => 'instruktur']
];

// Kita set password seragam untuk testing
$password_mentah = 'admin123';
// Biarkan PHP yang melakukan enkripsi (hash) dengan standar keamanan yang benar
$password_enkripsi = password_hash($password_mentah, PASSWORD_DEFAULT);

echo "<h2>Proses Pembuatan Akun Otomatis...</h2>";

foreach ($daftar_akun as $akun) {
    $nama  = $akun['nama'];
    $email = $akun['email'];
    $role  = $akun['role'];

    // 1. Hapus dulu akun dengan email ini jika sebelumnya sudah ada (yang hash-nya salah)
    mysqli_query($conn, "DELETE FROM users WHERE email = '$email'");

    // 2. Masukkan ulang akun dengan password hash yang 100% valid
    $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password_enkripsi', '$role')";
    
    if (mysqli_query($conn, $query)) {
        echo "<p style='color:green;'>✅ Akun <b>$role</b> ($email) berhasil dibuat!</p>";
    } else {
        echo "<p style='color:red;'>❌ Gagal membuat akun $role: " . mysqli_error($conn) . "</p>";
    }
}

echo "<hr>";
echo "<h3>Selesai! Silakan login menggunakan password: <b>admin123</b></h3>";
echo "<a href='login.php' style='display:inline-block; padding:10px 20px; background:blue; color:white; text-decoration:none; border-radius:5px;'>Menuju Halaman Login</a>";
?>