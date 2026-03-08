<?php
// middleware/auth.php
// Simple middleware to protect pages; use require_once at top of pages
session_start();
if (!isset($_SESSION['user'])) {
    // redirect to app login (root-relative) so includes from subfolders work
    header('Location: /kas_tabungan/auth/login.php');
    exit;
}
// convenience function to check role
function is_super() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'SUPER';
}
function is_wali() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'WALI';
}
