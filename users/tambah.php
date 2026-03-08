<?php
// users/tambah.php
// Add a new wali kelas (SUPER only)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama_user = isset($_POST['nama_user']) ? trim($_POST['nama_user']) : null;
    $role = $_POST['role'];
    $kelas = trim($_POST['kelas']);
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi';
    } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username,password,nama_user,role,kelas) VALUES (?,?,?,?,?)');
    $stmt->execute([$username,$hash,$nama_user,$role,$kelas]);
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
    <title>Tambah Wali - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Tambah Wali Kelas</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <label>Username<input type="text" name="username" required></label>
        <label>Nama<input type="text" name="nama_user"></label>
        <label>Password<input type="password" name="password" required></label>
        <label>Role
            <select name="role">
                <option value="WALI">WALI</option>
                <option value="SUPER">SUPER</option>
            </select>
        </label>
        <label>Kelas (kosongkan untuk SUPER)<input type="text" name="kelas"></label>
        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
</body>
</html>
