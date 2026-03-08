<?php
// users/reset_password.php
// Reset a user's password (SUPER only)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newpass = $_POST['password'];
    $hash = password_hash($newpass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->execute([$hash, $id]);
    header('Location: index.php');
    exit;
}
$user = $pdo->prepare('SELECT id, username, nama_user FROM users WHERE id = ?');
$user->execute([$id]);
$u = $user->fetch();
if (!$u) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Reset Password - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Reset Password untuk <?php echo htmlspecialchars($u['username']); ?> <?php echo $u['nama_user'] ? ' - ' . htmlspecialchars($u['nama_user']) : ''; ?></h2>
    <form method="post">
        <label>Password baru<input type="password" name="password" required></label>
        <button class="btn" type="submit">Reset</button>
    </form>
</main>
</body>
</html>
