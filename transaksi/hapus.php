<?php
// transaksi/hapus.php
// Delete a transaction. Ensure role permissions and balance integrity.
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: riwayat.php'); exit; }

// fetch transaction and student
$stmt = $pdo->prepare('SELECT t.*, s.kelas FROM transaksi t JOIN siswa s ON t.siswa_id = s.id WHERE t.id = ?');
$stmt->execute([$id]);
$t = $stmt->fetch();
if (!$t) { header('Location: riwayat.php'); exit; }

// permission: WALI only for their class
if (is_wali() && $t['kelas'] !== $_SESSION['user']['kelas']) { header('Location: ../index.php'); exit; }

// Deletion: ensure that after removing this transaction, no student's running balance goes negative at any point.
// Simplified rule: allow deletion if resulting total saldo >= 0.
$balStmt = $pdo->prepare("SELECT COALESCE(SUM(CASE WHEN jenis='SETOR' THEN jumlah WHEN jenis='TARIK' THEN -jumlah END),0) FROM transaksi WHERE siswa_id = ? AND id != ?");
$balStmt->execute([$t['siswa_id'],$id]);
$newBal = (float)$balStmt->fetchColumn();
if ($newBal < 0) {
    // cannot delete because it would create negative balance
    header('Location: riwayat.php?error=' . urlencode('Tidak boleh hapus: akan menyebabkan saldo negatif'));
    exit;
}

$del = $pdo->prepare('DELETE FROM transaksi WHERE id = ?');
$del->execute([$id]);
header('Location: riwayat.php?msg=' . urlencode('Transaksi dihapus'));
exit;
