<?php
// transaksi/tarik.php
// Record a withdrawal (tarik) for a student
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();
if (!is_super() && !is_wali()) { header('Location: ../index.php'); exit; }
if (is_super()) {
    $siswas = $pdo->query('SELECT id, nis, nama, kelas FROM siswa ORDER BY nama')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT id, nis, nama, kelas FROM siswa WHERE kelas = ? ORDER BY nama');
    $stmt->execute([$_SESSION['user']['kelas']]);
    $siswas = $stmt->fetchAll();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = (int)$_POST['siswa_id'];
    // parse amount allowing thousand separators like '.' or ',' (e.g. 50.000 or 1.234,56)
    $raw = trim($_POST['jumlah']);
    $raw = str_replace(' ', '', $raw);
    // If number uses comma as decimal separator (1.234,56) or dot as thousandsep (50.000)
    // normalize: remove dots, then replace comma with dot
    $normalized = str_replace('.', '', $raw);
    $normalized = str_replace(',', '.', $normalized);
    $jumlah = (float)$normalized;
    $keterangan = trim($_POST['keterangan']);
    if ($jumlah <= 0) { $error = 'Jumlah harus lebih dari 0'; }
    else {
        // compute current balance for siswa
        $balest = $pdo->prepare("SELECT COALESCE(SUM(CASE WHEN jenis='SETOR' THEN jumlah WHEN jenis='TARIK' THEN -jumlah END),0) as saldo FROM transaksi WHERE siswa_id = ?");
        $balest->execute([$siswa_id]);
        $cur = (float)$balest->fetchColumn();
        if ($jumlah > $cur) {
            $error = 'Saldo tidak mencukupi. Saldo saat ini: ' . number_format($cur,2);
        } else {
            $stmt = $pdo->prepare('INSERT INTO transaksi (siswa_id, jenis, jumlah, keterangan, created_at) VALUES (?,"TARIK",?,?,NOW())');
            $stmt->execute([$siswa_id,$jumlah,$keterangan]);
            header('Location: riwayat.php'); exit;
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tarik - Kas Tabungan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../navbar.php'; ?>
<main class="container">
    <h2>Tarik</h2>
    <?php if ($error): ?><p style="color:#000"><?php echo $error; ?></p><?php endif; ?>
    <form method="post">
        <label>Siswa
            <input type="text" id="searchStudent" placeholder="Cari siswa..." style="margin-bottom:8px;padding:8px;border:1px solid #000">
            <select id="siswaSelect" name="siswa_id" required>
                <?php foreach ($siswas as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nama'] . ' (' . $s['nis'] . ') - ' . $s['kelas']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Jumlah<input type="number" name="jumlah" step="0.01" required></label>
        <label>Keterangan<textarea name="keterangan"></textarea></label>
        <button class="btn" type="submit">Simpan</button>
    </form>
</main>
</body>
<script>
// Simple client-side filter for student select
(function(){
    var input = document.getElementById('searchStudent');
    var select = document.getElementById('siswaSelect');
    if (!input || !select) return;
    var opts = Array.from(select.options).map(function(o){ return {value:o.value, text:o.text}; });
    input.addEventListener('input', function(){
        var q = this.value.trim().toLowerCase();
        select.innerHTML = '';
        var found = 0;
        opts.forEach(function(o){
            if (q === '' || o.text.toLowerCase().indexOf(q) !== -1) {
                var opt = document.createElement('option');
                opt.value = o.value; opt.text = o.text;
                select.appendChild(opt);
                found++;
            }
        });
        if (found === 0) {
            var opt = document.createElement('option'); opt.value=''; opt.text='-- tidak ditemukan --'; opt.disabled=true;
            select.appendChild(opt);
        }
    });
})();
</script>
</html>
