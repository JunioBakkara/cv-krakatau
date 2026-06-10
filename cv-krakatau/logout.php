<?php
require_once __DIR__ . '/config/functions.php';
$_SESSION = [];
session_destroy();
session_start();
set_flash('success', 'Anda telah logout.');
redirect('login.php');
