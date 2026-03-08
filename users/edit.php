<?php
// users/edit.php
// Edit an existing wali user (SUPER only)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT id, username, nama_user, role, kelas FROM users WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nama_user = trim($_POST['nama_user']);
    $role = $_POST['role'];
    $kelas = trim($_POST['kelas']);
    if ($username === '') { $error = 'Username wajib diisi'; }
    else {
        $upd = $pdo->prepare('UPDATE users SET username = ?, nama_user = ?, role = ?, kelas = ? WHERE id = ?');
        $upd->execute([$username,$nama_user,$role,$kelas,$id]);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Wali - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Edit Wali</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <label>Username<input type="text" name="username" value="<?php echo htmlspecialchars($u['username']); ?>" required></label>
        <label>Nama<input type="text" name="nama_user" value="<?php echo htmlspecialchars($u['nama_user']); ?>"></label>
        <label>Role
            <select name="role">
                <option value="WALI" <?php echo $u['role']==='WALI'?'selected':''; ?>>WALI</option>
                <option value="SUPER" <?php echo $u['role']==='SUPER'?'selected':''; ?>>SUPER</option>
            </select>
        </label>
        <label>Kelas<input type="text" name="kelas" value="<?php echo htmlspecialchars($u['kelas']); ?>"></label>
        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
</body>
</html>
