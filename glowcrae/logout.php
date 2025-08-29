<?php
require_once __DIR__ . '/inc/init.php';
logout();
$bp = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
if ($bp === '' || $bp === '.') {
    $bp = '';
}
header('Location: ' . $bp . '/login.php');
exit;

