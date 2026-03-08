<?php
// transaksi/edit.php
// Edit a transaction. Ensure permissions and that update won't cause negative balances.
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: riwayat.php'); exit; }

$stmt = $pdo->prepare('SELECT t.*, s.nama, s.kelas FROM transaksi t JOIN siswa s ON t.siswa_id = s.id WHERE t.id = ?');
$stmt->execute([$id]);
$t = $stmt->fetch();
if (!$t) { header('Location: riwayat.php'); exit; }
if (is_wali() && $t['kelas'] !== $_SESSION['user']['kelas']) { header('Location: ../index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis = $_POST['jenis'];
    $raw = trim($_POST['jumlah']);
    $raw = str_replace(' ', '', $raw);
    $normalized = str_replace('.', '', $raw);
    $normalized = str_replace(',', '.', $normalized);
    $jumlah = (float)$normalized;
    $keterangan = trim($_POST['keterangan']);
    if ($jumlah <= 0) { $error = 'Jumlah harus lebih dari 0'; }
    else {
        // simulate new balance: sum of all transactions except this, plus the new transaction
        $balStmt = $pdo->prepare("SELECT COALESCE(SUM(CASE WHEN jenis='SETOR' THEN jumlah WHEN jenis='TARIK' THEN -jumlah END),0) FROM transaksi WHERE siswa_id = ? AND id != ?");
        $balStmt->execute([$t['siswa_id'],$id]);
        $base = (float)$balStmt->fetchColumn();
        $delta = ($jenis === 'SETOR') ? $jumlah : -$jumlah;
        $newTotal = $base + $delta;
        if ($newTotal < 0) {
            $error = 'Update gagal: akan menyebabkan saldo negatif (sisa: ' . number_format($base,2) . ')';
        } else {
            $upd = $pdo->prepare('UPDATE transaksi SET jenis = ?, jumlah = ?, keterangan = ? WHERE id = ?');
            $upd->execute([$jenis,$jumlah,$keterangan,$id]);
            header('Location: riwayat.php?msg=' . urlencode('Transaksi diperbarui'));
            exit;
        }
    }
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Transaksi - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Edit Transaksi</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <p>Siswa: <?php echo htmlspecialchars($t['nama']); ?> (<?php echo htmlspecialchars($t['kelas']); ?>)</p>
        <label>Jenis
            <select name="jenis">
                <option value="SETOR" <?php echo $t['jenis']==='SETOR'?'selected':''; ?>>SETOR</option>
                <option value="TARIK" <?php echo $t['jenis']==='TARIK'?'selected':''; ?>>TARIK</option>
            </select>
        </label>
        <label>Jumlah<input type="text" name="jumlah" value="<?php echo number_format($t['jumlah'],2); ?>"></label>
        <label>Keterangan<textarea name="keterangan"><?php echo htmlspecialchars($t['keterangan']); ?></textarea></label>
        <div style="margin-top:10px;display:flex;gap:8px">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn" href="riwayat.php">Batal</a>
        </div>
    </form>
</main>
</body>
</html>
