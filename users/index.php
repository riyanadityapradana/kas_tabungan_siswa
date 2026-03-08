<?php
// users/index.php
// List and manage wali kelas (accessible only to SUPER)
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
if (!is_super()) { header('Location: ../index.php'); exit; }
$pdo = getPDO();
$users = $pdo->query('SELECT id, username, role, kelas, nama_user FROM users ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Wali Kelas - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dataTables.local.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Wali Kelas</h2>
    <!-- Button opens modal for tambah wali -->
    <div class="toolbar">
        <button id="openModal" class="btn">Tambah Wali</button>
    </div>
    
    <!-- Modal: tambah wali -->
    <div id="modal" class="modal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button id="closeModal" class="modal-close" aria-label="Close">&times;</button>
            <h3 id="modalTitle">Tambah Wali Kelas</h3>
            <form method="post" action="tambah.php">
                <label>Username<input type="text" name="username" required></label>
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
    <table class="table" id="example1">
        <thead style="background:rgb(52, 58, 64, 1); color:white;">
            <tr>
                <th style="text-align: center; color: white;">ID</th>
                <th style="text-align: center; color: white;">Username</th>
                <th style="text-align: center; color: white;">Nama</th>
                <th style="text-align: center; color: white;">Role</th>
                <th style="text-align: center; color: white;">Kelas</th>
                <th style="text-align: center; color: white;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td><?php echo htmlspecialchars($u['nama_user']); ?></td>
                <td><?php echo $u['role']; ?></td>
                <td><?php echo htmlspecialchars($u['kelas']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $u['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $u['id']; ?>" onclick="return confirm('Hapus user ini?')">Hapus</a> |
                    <a href="reset_password.php?id=<?php echo $u['id']; ?>">Reset Password</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<script>
    // Modal open/close logic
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
        // close on escape
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape') hide(); });
    })();
</script>
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/simple-datatable.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#example1').DataTable({
            "lengthChange": false,
            "paging":true,
            "pagingType":"numbers",
            "scrollCollapse": true,
            "ordering":true,
            "info":false,
            "language":{
                "decimal":       "",
                "sEmptyTable":   "Tidak ada data yang tersedia pada tabel ini",
                "sProcessing":   "Sedang memproses...",
                "sLengthMenu":   "Tampilkan _MENU_ entri",
                "sZeroRecords":  "Tidak ditemukan data yang sesuai",
                "sInfo":         "Showing _START_ to _END_ of _TOTAL_ entri",
                "sInfoEmpty":    "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sInfoPostFix":  "",
                "sSearch":       "",
                "searchPlaceholder": "Cari Data..",
                "sUrl":          "",
                "oPaginate": {
                    "sFirst":    "Pertama",
                    "sPrevious": "Sebelumnya",
                    "sNext":     "Selanjutnya",
                    "sLast":     "Terakhir"
                }
            }
        });
        
    });
</script>
</body>
</html>
