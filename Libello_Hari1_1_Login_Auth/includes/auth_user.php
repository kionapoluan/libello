<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Jangan logout kalau session masih ada user_id atau username
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    // Cek apakah ada session alternatif
    if (!empty($_SESSION['user_id']) && empty($_SESSION['role'])) {
        $_SESSION['role'] = 'user';
    } else {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
        $root   = str_replace('\\', '/', realpath(__DIR__ . '/..'));
        $depth  = substr_count(str_replace($root . '/', '', $script), '/');
        $prefix = str_repeat('../', $depth);
        header("Location: " . $prefix . "login.php");
        exit;
    }
}
