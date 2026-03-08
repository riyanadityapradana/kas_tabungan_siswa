<?php
// siswa/edit.php
// Edit a student (access rules as index)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
// fetch
$stmt = $pdo->prepare('SELECT * FROM siswa WHERE id = ?');
$stmt->execute([$id]);
$siswa = $stmt->fetch();
if (!$siswa) { header('Location: index.php'); exit; }
if (is_wali() && $siswa['kelas'] !== $_SESSION['user']['kelas']) { header('Location: ../index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = is_super() ? trim($_POST['kelas']) : $siswa['kelas'];
    if ($nis === '' || $nama === '') { $error = 'NIS dan Nama wajib diisi'; }
    else {
        $stmt = $pdo->prepare('UPDATE siswa SET nis = ?, nama = ?, kelas = ? WHERE id = ?');
        $stmt->execute([$nis,$nama,$kelas,$id]);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Siswa - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Edit Siswa</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <label>NIS<input type="text" name="nis" value="<?php echo htmlspecialchars($siswa['nis']); ?>" required></label>
        <label>Nama<input type="text" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required></label>
        <?php if (is_super()): ?>
            <label>Kelas<input type="text" name="kelas" value="<?php echo htmlspecialchars($siswa['kelas']); ?>"></label>
        <?php endif; ?>
        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
</body>
</html>
