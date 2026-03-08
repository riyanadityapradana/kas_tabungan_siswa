<?php
// laporan/saldo.php
// Show saldo per siswa. SUPER sees all, WALI sees only their kelas.
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
if (is_super()) {
    $stmt = $pdo->query("SELECT s.id, s.nis, s.nama, s.kelas, 
        COALESCE((SELECT SUM(CASE WHEN jenis='SETOR' THEN jumlah WHEN jenis='TARIK' THEN -jumlah END) FROM transaksi t WHERE t.siswa_id = s.id),0) AS saldo
        FROM siswa s ORDER BY s.kelas, s.nama");
    $rows = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT s.id, s.nis, s.nama, s.kelas, 
        COALESCE((SELECT SUM(CASE WHEN jenis='SETOR' THEN jumlah WHEN jenis='TARIK' THEN -jumlah END) FROM transaksi t WHERE t.siswa_id = s.id),0) AS saldo
        FROM siswa s WHERE s.kelas = ? ORDER BY s.nama");
    $stmt->execute([$_SESSION['user']['kelas']]);
    $rows = $stmt->fetchAll();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Saldo Siswa - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dataTables.local.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Saldo Siswa</h2>
    <table class="table" id="example1">
        <thead style="background:rgb(52, 58, 64, 1); color:white;">
            <tr>
                <th style="text-align: center; color: white;">ID</th>
                <th style="text-align: center; color: white;">NIS</th>
                <th style="text-align: center; color: white;">Nama</th>
                <th style="text-align: center; color: white;">Kelas</th>
                <th style="text-align: center; color: white;">Saldo</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['nis']); ?></td>
                <td><?php echo htmlspecialchars($r['nama']); ?></td>
                <td><?php echo htmlspecialchars($r['kelas']); ?></td>
                <td><?php echo number_format($r['saldo'],2); ?></td>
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
