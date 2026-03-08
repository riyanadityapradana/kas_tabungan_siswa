<?php
// index.php
// Dashboard page for kas_tabungan
require_once __DIR__ . '/middleware/auth.php';
require_once __DIR__ . '/config/database.php';

$pdo = getPDO();
$user = $_SESSION['user'];

// For SUPER show overall counts; for WALI show class counts
if (is_super()) {
    $totalSiswa = $pdo->query('SELECT COUNT(*) FROM siswa')->fetchColumn();
    $totalTransaksi = $pdo->query('SELECT COUNT(*) FROM transaksi')->fetchColumn();
} else {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE kelas = ?');
    $stmt->execute([$user['kelas']]);
    $totalSiswa = $stmt->fetchColumn();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM transaksi t JOIN siswa s ON t.siswa_id = s.id WHERE s.kelas = ?');
    $stmt->execute([$user['kelas']]);
    $totalTransaksi = $stmt->fetchColumn();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard - Kas Tabungan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
<main class="container">
    <h2>Dashboard</h2>
    <div class="cards">
        <div class="card">
            <h3>Total Siswa</h3>
            <p class="big"><?php echo $totalSiswa; ?></p>
        </div>
        <div class="card">
            <h3>Total Transaksi</h3>
            <p class="big"><?php echo $totalTransaksi; ?></p>
        </div>
    </div>
</main>
</body>
</html>
