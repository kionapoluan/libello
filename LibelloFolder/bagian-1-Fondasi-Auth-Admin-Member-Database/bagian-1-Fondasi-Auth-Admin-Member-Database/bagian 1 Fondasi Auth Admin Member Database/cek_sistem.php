<?php
/**
 * cek_sistem.php — halaman diagnosa instalasi Libello.
 * Buka: http://localhost/<nama-folder>/cek_sistem.php
 * HAPUS file ini kalau sudah dipakai di server publik.
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$checks = [];
function add(&$c, $name, $ok, $hint = '') { $c[] = [$name, $ok, $hint]; }

add($checks, 'PHP version ' . PHP_VERSION . ' (requires 7.4+)', version_compare(PHP_VERSION, '7.4.0', '>='));
foreach (['pdo_mysql', 'mbstring', 'fileinfo', 'gd'] as $ext) {
    add($checks, "PHP extension: $ext", extension_loaded($ext),
        $ext === 'pdo_mysql' ? 'Required. Enable it in php.ini' : 'Recommended');
}

$envOk = file_exists(__DIR__ . '/.env.php');
add($checks, '.env.php file exists', $envOk, 'Copy from .env and rename it to .env.php');

$pdo = null;
if ($envOk) {
    try {
        require_once __DIR__ . '/db.php';
        add($checks, 'Database connection "' . DB_NAME . '"', true);
    } catch (Throwable $e) {
        add($checks, 'Database connection', false, $e->getMessage());
    }
}

if ($pdo instanceof PDO) {
    $need = ['anggota','announcements','ann_read_log','buku','damaged_books','denda','favorit_buku','gosend_return',
             'kategori','login_history','mau_dibaca','pets','pinjam','pinjam_request','reviews','room_layout',
             'sudah_dibaca','users','wishlist'];
    $have = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()")->fetchAll(PDO::FETCH_COLUMN);
    $miss = array_diff($need, $have);
    add($checks, 'All tables exist (' . count($need) . ' tables)', !$miss, $miss ? 'Missing: ' . implode(', ', $miss) . ' → import libello_full.sql' : '');

    $c = $pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME='buku' AND COLUMN_NAME='sinopsis'")->fetchColumn();
    add($checks, 'Column buku.sinopsis exists', (int)$c > 0, 'Will be created automatically when opening Add Book (requires ALTER permission)');

    $c = $pdo->query("SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE() AND TRIGGER_NAME='sync_users_to_anggota'")->fetchColumn();
    add($checks, 'Trigger sync_users_to_anggota', (int)$c > 0, 'Optional — registration still works without the trigger');
}

foreach (['uploads/covers', 'uploads/announcements', 'uploads/payment_proof', 'uploads/payment'] as $d) {
    $path = __DIR__ . '/' . $d;
    add($checks, "Folder $d is writable", is_dir($path) && is_writable($path),
        'Mac/Linux: run  chmod -R 777 uploads  in the project folder');
}
add($checks, 'Upload limit: ' . ini_get('upload_max_filesize') . ' / post ' . ini_get('post_max_size'), true);
$allOk = true;
foreach ($checks as [$n, $ok, $h]) {
    $optional = (stripos($h, 'optional') !== false || stripos($h, 'recommended') !== false || stripos($h, 'automatically') !== false);
    if (!$ok && !$optional) $allOk = false;
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Libello System Check</title>
<style>
body{font-family:Georgia,serif;background:#ebe4cf;color:#381424;max-width:760px;margin:30px auto;padding:0 16px}
h1{color:#562037}.row{background:#f7f3e7;border-left:5px solid #767e61;padding:10px 14px;margin:8px 0;border-radius:8px}
.row.bad{border-color:#ad3651;background:#faedf0}.hint{font-size:.85rem;color:#74573a;margin-top:4px}
a.btn{display:inline-block;margin-top:16px;background:#562037;color:#ffffff;padding:10px 20px;border-radius:8px;text-decoration:none}
</style></head><body>
<h1>📚 Libello System Check</h1>
<?php foreach ($checks as [$name, $ok, $hint]): ?>
  <div class="row <?= $ok ? '' : 'bad' ?>"><?= $ok ? '✅' : '❌' ?> <?= htmlspecialchars($name) ?>
  <?php if (!$ok && $hint): ?><div class="hint"><?= htmlspecialchars($hint) ?></div><?php endif; ?></div>
<?php endforeach; ?>
<?php if ($allOk): ?><p><strong>All set!</strong></p><a class="btn" href="login.php">Open Libello →</a>
<?php else: ?><p><strong>Fix the items marked ❌, then refresh this page.</strong></p><?php endif; ?>
</body></html>
