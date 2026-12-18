<?php
session_start();

// hapus variabel sessionnya 
$_SESSION = array();

// unset semua data session
session_unset();

// hancurkan session
session_destroy();

// back to login
header("location: ../pages/login/index.php");
exit();
