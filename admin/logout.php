<?php
session_start();
session_destroy(); // Hancurkan semua sesi
header("Location: login.php"); // Kembalikan ke halaman login
?>