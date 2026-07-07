<?php
session_start();

// Hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Tendang kembali ke login
header("Location: login.php");
exit;
?>