<?php
// transaksi/riwayat.php
// Transaction history; SUPER sees all, WALI sees their kelas
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
if (is_super()) {
    $stmt = $pdo->query('SELECT t.*, s.nama, s.nis, s.kelas FROM transaksi t JOIN siswa s ON t.siswa_id = s.id ORDER BY t.created_at DESC');
    $rows = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT t.*, s.nama, s.nis, s.kelas FROM transaksi t JOIN siswa s ON t.siswa_id = s.id WHERE s.kelas = ? ORDER BY t.created_at DESC');
    $stmt->execute([$_SESSION['user']['kelas']]);
    $rows = $stmt->fetchAll();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Riwayat Transaksi - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Local DataTables-like CSS -->
    <link rel="stylesheet" href="../assets/css/dataTables.local.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Riwayat Transaksi</h2>
    <!-- Button opens modal for tambah wali -->
    <div class="toolbar">
        <a href="setor.php" class="btn">Setor</a>
        <a href="tarik.php" class="btn">Tarik</a>
    </div>
    <table class="table" id="example1">
        <thead style="background:rgb(52, 58, 64, 1); color:white;">
            <tr>
                <th style="text-align: center; color: white;">ID</th>
                <th style="text-align: center; color: white;">Siswa</th>
                <th style="text-align: center; color: white;">Kelas</th>
                <th style="text-align: center; color: white;">Jenis</th>
                <th style="text-align: center; color: white;">Jumlah</th>
                <th style="text-align: center; color: white;">Keterangan</th>
                <th style="text-align: center; color: white;">Tanggal</th>
                <th style="text-align: center; color: white;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['nama'] . ' (' . $r['nis'] . ')'); ?></td>
                <td><?php echo htmlspecialchars($r['kelas']); ?></td>
                <td><?php echo $r['jenis']; ?></td>
                <td><?php echo number_format($r['jumlah'],2); ?></td>
                <td><?php echo htmlspecialchars($r['keterangan']); ?></td>
                <td><?php echo $r['created_at']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $r['id']; ?>">Edit</a> |
                    <a href="hapus.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<!-- Local jquery shim and simple datatable implementation -->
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
