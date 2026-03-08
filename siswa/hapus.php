<?php
// siswa/hapus.php
// Delete a student (with simple confirmation)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
// check ownership
$stmt = $pdo->prepare('SELECT * FROM siswa WHERE id = ?');
$stmt->execute([$id]);
$s = $stmt->fetch();
if (!$s) { header('Location: index.php'); exit; }
if (is_wali() && $s['kelas'] !== $_SESSION['user']['kelas']) { header('Location: ../index.php'); exit; }
$pdo->prepare('DELETE FROM siswa WHERE id = ?')->execute([$id]);
header('Location: index.php');
exit;
