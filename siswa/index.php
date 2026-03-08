<?php
// siswa/index.php
// Manage students. SUPER sees all, WALI sees their kelas only
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
if (is_super()) {
    $stmt = $pdo->query('SELECT * FROM siswa ORDER BY id DESC');
    $siswas = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM siswa WHERE kelas = ? ORDER BY id DESC');
    $stmt->execute([$_SESSION['user']['kelas']]);
    $siswas = $stmt->fetchAll();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Siswa - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dataTables.local.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Data Siswa</h2>
    <div class="toolbar">
        <a href="tambah.php" class="btn">Tambah Siswa</a>
    </div>
    <table class="table" id="example1">
        <thead style="background:rgb(52, 58, 64, 1); color:white;">
            <tr>
                <th style="text-align: center; color: white;">ID</th>
                <th style="text-align: center; color: white;">NIS</th>
                <th style="text-align: center; color: white;">Nama</th>
                <th style="text-align: center; color: white;">Kelas</th>
                <th style="text-align: center; color: white;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($siswas as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['nis']); ?></td>
                <td><?php echo htmlspecialchars($s['nama']); ?></td>
                <td><?php echo htmlspecialchars($s['kelas']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $s['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $s['id']; ?>" onclick="return confirm('Hapus siswa?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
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
