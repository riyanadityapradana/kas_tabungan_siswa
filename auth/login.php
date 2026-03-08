<?php
// auth/login.php
// Login form for kas_tabungan app
// Comments: simple login page using only black & white styling
session_start();
if (isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Login Kas Tabungan Siswa Sekolah</h1>
    <form action="proses_login.php" method="post">
        <label>Username
            <input type="text" name="username" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn">Login</button>
    </form>
    <!-- Tambah Wali button & modal -->
    <div style="margin-top:16px">
        <button id="openModal" class="btn">Tambah User</button>
    </div>

    <div id="modal" class="modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button id="closeModal" class="modal-close" aria-label="Close">&times;</button>
            <h3 id="modalTitle">Tambah Wali Kelas</h3>
            <form method="post" action="register_wali.php">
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
                <div style="margin-top:10px;display:flex;gap:8px">
                    <button type="submit" class="btn">Simpan</button>
                    <button type="button" id="cancelModal" class="btn">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <p style="font-size:12px;color:#333;">Contoh akun: SUPER - username: admin, password: admin | WALI - username: wali1, password: wali123</p>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div class="container"><p style="color:#000"><?php echo htmlspecialchars($_GET['msg']); ?></p></div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="container"><p style="color:#000"><?php echo htmlspecialchars($_GET['error']); ?></p></div>
<?php endif; ?>
</body>
<script>
    (function(){
        var open = document.getElementById('openModal');
        var modal = document.getElementById('modal');
        var close = document.getElementById('closeModal');
        var cancel = document.getElementById('cancelModal');
        function show(){ modal.setAttribute('aria-hidden','false'); }
        function hide(){ modal.setAttribute('aria-hidden','true'); }
        open && open.addEventListener('click', show);
        close && close.addEventListener('click', hide);
        cancel && cancel.addEventListener('click', hide);
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape') hide(); });
    })();
</script>
</html>
