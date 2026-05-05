<?php
session_start();

// hapus semua session
session_destroy();

// redirect ke login
header("Location: ../../auth/login.php");
exit;
?>