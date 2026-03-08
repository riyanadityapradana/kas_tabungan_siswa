<?php
// auth/register_wali.php
// Public endpoint to create a wali (used by modal on login page)
// WARNING: this endpoint allows creating users without prior authentication.
// It's intended for convenience; for production restrict access or remove.

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role = isset($_POST['role']) ? $_POST['role'] : 'WALI';
$kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : null;
$nama_user = isset($_POST['nama_user']) ? trim($_POST['nama_user']) : null;

if ($username === '' || $password === '') {
    header('Location: login.php?error=' . urlencode('Username dan password wajib diisi'));
    exit;
}

try {
    $pdo = getPDO();
    // check existing username
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        header('Location: login.php?error=' . urlencode('Username sudah terdaftar'));
        exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username,password,nama_user,role,kelas) VALUES (?,?,?,?,?)');
    $stmt->execute([$username,$hash,$nama_user,$role,$kelas]);
    header('Location: login.php?msg=' . urlencode('User berhasil dibuat'));
    exit;
} catch (Exception $e) {
    header('Location: login.php?error=' . urlencode('Terjadi error: ' . $e->getMessage()));
    exit;
}
