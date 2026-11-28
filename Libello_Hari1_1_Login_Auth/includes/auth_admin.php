<?php
// auth_admin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Detect project root relative to current script
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
    $incDir  = str_replace('\\', '/', __DIR__);
    $root    = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $depth   = substr_count(str_replace($root . '/', '', $script), '/');
    $prefix  = str_repeat('../', $depth);
    header("Location: " . $prefix . "login.php");
    exit;
}
