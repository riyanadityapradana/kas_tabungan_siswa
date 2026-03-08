<?php
// auth/proses_login.php
// Process login request, start session, and redirect based on role
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];

try {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, username, password, role, kelas, nama_user FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        // login success
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'nama_user' => $user['nama_user'],
            'role' => $user['role'],
            'kelas' => $user['kelas']
        ];
        header('Location: ../index.php');
        exit;
    } else {
        // failed
        $_SESSION['error'] = 'Username atau password salah';
        header('Location: login.php');
        exit;
    }
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
