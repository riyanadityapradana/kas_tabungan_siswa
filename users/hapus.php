<?php
// users/hapus.php
// Delete a user (SUPER only)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

// prevent deleting self
if ($_SESSION['user']['id'] == $id) {
    header('Location: index.php?error=' . urlencode('Tidak bisa menghapus akun sendiri'));
    exit;
}

$del = $pdo->prepare('DELETE FROM users WHERE id = ?');
$del->execute([$id]);
header('Location: index.php?msg=' . urlencode('User dihapus'));
exit;
