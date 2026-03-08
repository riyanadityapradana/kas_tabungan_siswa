<?php
// siswa/tambah.php
// Add student. WALI can only add to their class
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = is_super() ? trim($_POST['kelas']) : $_SESSION['user']['kelas'];
    if ($nis === '' || $nama === '') {
        $error = 'NIS dan Nama wajib diisi';
    } else {
        $stmt = $pdo->prepare('INSERT INTO siswa (nis,nama,kelas) VALUES (?,?,?)');
        $stmt->execute([$nis,$nama,$kelas]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Siswa - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Tambah Siswa</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <label>NIS<input type="text" name="nis" required></label>
        <label>Nama<input type="text" name="nama" required></label>
        <?php if (is_super()): ?>
            <label>Kelas<input type="text" name="kelas"></label>
        <?php endif; ?>
        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
</body>
</html>
