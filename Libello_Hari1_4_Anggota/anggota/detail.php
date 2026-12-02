<?php
require_once '../includes/auth_admin.php';
require_once '../db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$judul_halaman = 'Detail Member';
$menu = 'anggota';

require_once '../includes/header_admin.php';

$user = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$user->execute([$id]);
$user = $user->fetch();
if (!$user) { header("Location: index.php"); exit; }

// Favorit buku
$favs = $pdo->prepare("SELECT f.urutan, b.judul, b.pengarang FROM favorit_buku f JOIN buku b ON f.buku_id=b.id WHERE f.user_id=? ORDER BY f.urutan");
$favs->execute([$id]);
$favs = $favs->fetchAll();

// Riwayat pinjam (via anggota join)
$pinjam = $pdo->prepare("
    SELECT p.*, b.judul FROM pinjam p
    JOIN buku b ON p.buku_id=b.id
    JOIN anggota a ON p.anggota_id=a.id
    WHERE a.username=?
    ORDER BY p.tgl_pinjam DESC LIMIT 10
");
$pinjam->execute([$user['username']]);
$pinjamList = $pinjam->fetchAll();

// Request pending
$requests = $pdo->prepare("SELECT pr.*, b.judul FROM pinjam_request pr JOIN buku b ON pr.buku_id=b.id WHERE pr.user_id=? ORDER BY pr.created_at DESC LIMIT 10");
$requests->execute([$id]);
$requestList = $requests->fetchAll();

$nama = $user['nama'] ?? $user['username'];
$inisial = strtoupper(implode('', array_map(fn($w)=>$w[0], array_slice(explode(' ',$nama),0,2))));
?>
<style>
.detail-grid{display:grid;grid-template-columns:280px 1fr;gap:20px;}
@media(max-width:800px){.detail-grid{grid-template-columns:1fr;}}
.dcard{background:#fff;border-radius:16px;box-shadow:0 2px 14px rgba(0,0,0,.07);overflow:hidden;margin-bottom:18px;}
.dcard-hdr{padding:14px 20px;border-bottom:1px solid #f0f0f0;font-weight:700;font-size:.9rem;color:#2c3e50;}
.avatar-top{background:linear-gradient(135deg,#667eea,#764ba2);padding:32px 20px;text-align:center;}
.av-circle{width:70px;height:70px;border-radius:50%;background:rgba(255,255,255,.25);border:3px solid rgba(255,255,255,.6);display:inline-flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;color:#fff;margin-bottom:10px;}
.av-name{color:#fff;font-weight:700;font-size:1rem;}
.av-user{color:rgba(255,255,255,.7);font-size:.8rem;}
.info-list li{display:flex;gap:10px;padding:10px 18px;border-bottom:1px solid #f8f8f8;font-size:.84rem;color:#555;}
.info-list li:last-child{border-bottom:none;}
.fav-row{display:flex;align-items:center;gap:10px;padding:10px 18px;border-bottom:1px solid #f8f8f8;}
.fav-row:last-child{border-bottom:none;}
.fav-n{width:24px;height:24px;border-radius:50%;background:#667eea;color:#fff;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.fav-info .t{font-size:.84rem;font-weight:600;color:#2c3e50;}
.fav-info .a{font-size:.74rem;color:#aaa;}
table.dt{width:100%;border-collapse:collapse;}
table.dt th{background:#f8f9fa;padding:10px 16px;font-size:.76rem;color:#888;text-transform:uppercase;border-bottom:1px solid #f0f0f0;}
table.dt td{padding:11px 16px;font-size:.85rem;border-bottom:1px solid #f8f8f8;color:#444;}
</style>

<div style="margin-bottom:16px;">
  <a href="index.php" style="color:#667eea;font-size:.88rem;text-decoration:none;">← Back to Members</a>
</div>

<div class="detail-grid">
  <!-- KIRI -->
  <div>
    <div class="dcard">
      <div class="avatar-top">
        <div class="av-circle"><?= htmlspecialchars($inisial) ?></div>
        <div class="av-name"><?= htmlspecialchars($nama) ?></div>
        <div class="av-user">@<?= htmlspecialchars($user['username']) ?></div>
      </div>
      <ul class="info-list" style="padding:0;list-style:none;margin:0;">
        <li><span>📧</span><?= htmlspecialchars($user['email']??'-') ?></li>
        <li><span>📱</span><?= htmlspecialchars($user['no_hp']??$user['phone']??'-') ?></li>
        <?php if (!empty($user['bio'])): ?>
        <li><span>💬</span><em><?= htmlspecialchars($user['bio']) ?></em></li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">⭐ Buku Favorit (<?= count($favs) ?>/5)</div>
      <?php if (empty($favs)): ?>
        <div style="padding:20px;text-align:center;color:#ccc;font-size:.85rem;">No books yet favorit</div>
      <?php else: ?>
        <?php foreach ($favs as $f): ?>
        <div class="fav-row">
          <div class="fav-n"><?= $f['urutan'] ?></div>
          <div class="fav-info">
            <div class="t"><?= htmlspecialchars($f['judul']) ?></div>
            <div class="a"><?= htmlspecialchars($f['pengarang']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- KANAN -->
  <div>
    <div class="dcard">
      <div class="dcard-hdr">🔄 Loan History</div>
      <table class="dt">
        <thead><tr><th>#</th><th>Book Title</th><th>Borrow Date</th><th>Return Date</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (empty($pinjamList)): ?>
          <tr><td colspan="5" class="text-center text-muted" style="padding:20px;">No loans yet</td></tr>
        <?php else: foreach ($pinjamList as $i=>$p): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($p['judul']) ?></td>
            <td><?= $p['tgl_pinjam'] ? date('d/m/Y',strtotime($p['tgl_pinjam'])) : '-' ?></td>
            <td><?= $p['tgl_kembali'] ? date('d/m/Y',strtotime($p['tgl_kembali'])) : '-' ?></td>
            <td><?php if ($p['status']==='dikembalikan'): ?><span class="badge bg-success">Dikembalikan</span>
                <?php else: ?><span class="badge bg-warning text-dark">Dipinjam</span><?php endif; ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">📋 Borrow Requests</div>
      <table class="dt">
        <thead><tr><th>#</th><th>Book Title</th><th>Tgl Request</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (empty($requestList)): ?>
          <tr><td colspan="4" class="text-center text-muted" style="padding:20px;">No requests yet</td></tr>
        <?php else: foreach ($requestList as $i=>$r): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($r['judul']) ?></td>
            <td><?= date('d/m/Y',strtotime($r['created_at'])) ?></td>
            <td><?php
              if ($r['status']==='pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
              elseif ($r['status']==='approved') echo '<span class="badge bg-success">Approved</span>';
              else echo '<span class="badge bg-danger">Rejected</span>';
            ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
