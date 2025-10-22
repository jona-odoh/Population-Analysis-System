<?php require_once __DIR__ . '/../init.php'; 
session_destroy();
session_start();
$_SESSION['flash'] = ['type'=>'info','msg'=>'You have been logged out'];
redirect('auth/login.php');
