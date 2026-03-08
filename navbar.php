<?php
// navbar.php
// Shared navigation bar that adapts to user role (black & white only)
require_once __DIR__ . '/middleware/auth.php';
$user = $_SESSION['user'];
?>
<nav class="nav">
    <div class="nav-left">
        <a class="brand" href="/kas_tabungan/index.php">Kas Tabungan</a>
    </div>
    <div class="nav-right">
        <?php if (is_super()): ?>
            <a href="/kas_tabungan/index.php">Dashboard</a>
            <a href="/kas_tabungan/users/index.php">Wali Kelas</a>
            <a href="/kas_tabungan/siswa/index.php">Semua Siswa</a>
            <a href="/kas_tabungan/laporan/kas.php">Laporan Sekolah</a>
        <?php elseif (is_wali()): ?>
            <a href="/kas_tabungan/index.php">Dashboard</a>
            <a href="/kas_tabungan/siswa/index.php">Siswa</a>
            <a href="/kas_tabungan/transaksi/riwayat.php">Transaksi</a>
            <a href="/kas_tabungan/laporan/saldo.php">Laporan</a>
        <?php endif; ?>
    <span class="nav-user">Logged: <?php echo htmlspecialchars($user['username']); ?><?php echo !empty($user['nama_user']) ? ' - ' . htmlspecialchars($user['nama_user']) : ''; ?></span>
    <a href="/kas_tabungan/auth/logout.php" class="btn" style="margin-left: 12px; color: white;">Logout</a>
    </div>
</nav>
