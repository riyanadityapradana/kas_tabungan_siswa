<?php
// laporan/kas.php
// Simple school-level report: total setoran & tarik
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$totals = $pdo->query("SELECT 
    SUM(CASE WHEN jenis='SETOR' THEN jumlah ELSE 0 END) AS total_setor,
    SUM(CASE WHEN jenis='TARIK' THEN jumlah ELSE 0 END) AS total_tarik
    FROM transaksi")->fetch();
$balance = $totals['total_setor'] - $totals['total_tarik'];
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Laporan Kas - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Laporan Kas Sekolah</h2>
    <div class="cards">
        <div class="card">
            <h3>Total Setor</h3>
            <p class="big"><?php echo number_format($totals['total_setor']?:0,2); ?></p>
        </div>
        <div class="card">
            <h3>Total Tarik</h3>
            <p class="big"><?php echo number_format($totals['total_tarik']?:0,2); ?></p>
        </div>
        <div class="card">
            <h3>Saldo Sekolah</h3>
            <p class="big"><?php echo number_format($balance?:0,2); ?></p>
        </div>
    </div>
</main>
</body>
</html>
