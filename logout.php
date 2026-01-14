<?php
// Memulai session agar sistem tahu session mana yang akan dihapus
session_start();

// Menghapus semua data session yang tersimpan (seperti username admin)
session_destroy();

// Mengarahkan user kembali ke halaman login dengan pesan sukses
header("location: login.php?pesan=logout");
exit;
?>