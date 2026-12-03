<?php
require_once '../includes/auth_admin.php';
require_once '../db.php';
require_once '../includes/profile.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$judul_halaman = 'Detail Member';
$menu = 'anggota';

profile_ensure_schema($pdo);

$user = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$user->execute([$id]);
$user = $user->fetch(PDO::FETCH_ASSOC);
if (!$user) { header("Location: index.php"); exit; }

// Moderasi: admin bisa mencopot foto profil / banner / status member yang tidak pantas
$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    if (!profile_csrf_ok()) {
        $flash = 'Invalid session token, please try again.';
    } elseif ($act === 'remove_avatar') {
        profile_delete_file($user['avatar'] ?? null);
        $pdo->prepare("UPDATE users SET avatar = NULL WHERE id = ?")->execute([$user['id']]);
        $flash = 'Profile photo removed.';
    } elseif ($act === 'remove_banner') {
        profile_delete_file($user['banner'] ?? null);
        $pdo->prepare("UPDATE users SET banner = NULL, banner_pos = 50 WHERE id = ?")->execute([$user['id']]);
        $flash = 'Banner removed.';
    } elseif ($act === 'clear_texts') {
        $pdo->prepare("UPDATE users SET bio = NULL, status_emoji = NULL, status_text = NULL, fav_quote = NULL, quote_by = NULL WHERE id = ?")->execute([$user['id']]);
        $flash = 'Bio, status, and quote cleared.';
    }
    header('Location: detail.php?id=' . (int)$user['id'] . '&message=' . urlencode($flash));
    exit;
}
if (isset($_GET['message'])) $flash = (string)$_GET['message'];

require_once '../includes/header_admin.php';

$card = profile_admin_card($pdo, $user, '../');
$user = $card['user'];
$csrf = profile_csrf();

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

$nama = $card['name'];
$lv = $card['lv']; $st = $card['s'];
$bannerStyle = $card['banner_url']
    ? "background-image:url('" . htmlspecialchars($card['banner_url'], ENT_QUOTES) . "');background-position:50% " . $card['banner_pos'] . "%"
    : "background-image:" . $card['gradient'];
?>
<?= profile_admin_css() ?>
<style>
.detail-grid{display:grid;grid-template-columns:280px 1fr;gap:20px;}
@media(max-width:800px){.detail-grid{grid-template-columns:1fr;}}
.dcard{background:#ffffff;border-radius:16px;box-shadow:0 2px 14px rgba(0,0,0,.07);overflow:hidden;margin-bottom:18px;}
.dcard-hdr{padding:14px 20px;border-bottom:1px solid #f2eddc;font-weight:700;font-size:.9rem;color:#493440;}
.pf-banner{height:120px;background-size:cover;background-repeat:no-repeat;}
.avatar-top{text-align:center;padding:0 20px 16px;}
.avatar-top .av-ring{width:104px;height:104px;margin:-52px auto 10px;}
.avatar-top .av-inner{font-size:2rem;}
.av-name{color:#493440;font-weight:700;font-size:1.05rem;}
.av-user{color:#997b89;font-size:.8rem;margin-bottom:6px;}
.av-status{font-size:.82rem;color:#6b5a45;font-style:italic;margin-top:8px;}
.mini-stats{display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid #f2eddc;}
.mini-stats div{padding:12px 6px;text-align:center;border-right:1px solid #f2eddc;}
.mini-stats div:last-child{border-right:none;}
.mini-stats b{display:block;font-size:1.1rem;color:#5E233C;}
.mini-stats span{font-size:.62rem;text-transform:uppercase;color:#91724c;font-weight:700;}
.xp-bar{height:7px;background:#f0ebd9;border-radius:6px;overflow:hidden;margin:10px 20px 4px;}
.xp-bar i{display:block;height:100%;background:linear-gradient(90deg,#5E233C,#886945);}
.xp-note{font-size:.72rem;color:#91724c;padding:0 20px 14px;text-align:center;}
.bdg-grid{display:flex;flex-wrap:wrap;gap:8px;padding:14px 18px;}
.bdg{display:flex;align-items:center;gap:6px;background:#f7f1f4;border-radius:20px;padding:5px 11px;font-size:.76rem;color:#503946;}
.bdg.off{opacity:.38;filter:grayscale(1);}
.mod-btn{border:1px solid #e3d8b8;background:#fff;color:#5E233C;border-radius:9px;padding:7px 12px;font-size:.78rem;font-weight:700;cursor:pointer;}
.mod-btn:hover{background:#5E233C;color:#fff;}
.mod-btn:disabled{opacity:.4;cursor:not-allowed;}
.mod-row{display:flex;flex-wrap:wrap;gap:8px;padding:14px 18px;}
.quote{padding:14px 20px;font-style:italic;color:#5E233C;border-top:1px solid #f6f2e6;font-size:.84rem;}
.info-list li{display:flex;gap:10px;padding:10px 18px;border-bottom:1px solid #f6f2e6;font-size:.84rem;color:#634957;}
.info-list li:last-child{border-bottom:none;}
.fav-row{display:flex;align-items:center;gap:10px;padding:10px 18px;border-bottom:1px solid #f6f2e6;}
.fav-row:last-child{border-bottom:none;}
.fav-n{width:24px;height:24px;border-radius:50%;background:#b498a4;color:#ffffff;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.fav-info .t{font-size:.84rem;font-weight:600;color:#493440;}
.fav-info .a{font-size:.74rem;color:#b69ba7;}
table.dt{width:100%;border-collapse:collapse;}
table.dt th{background:#f7f1f4;padding:10px 16px;font-size:.76rem;color:#997b89;text-transform:uppercase;border-bottom:1px solid #f2eddc;}
table.dt td{padding:11px 16px;font-size:.85rem;border-bottom:1px solid #f6f2e6;color:#503946;}
</style>

<?php if ($flash !== ''): ?>
<div class="alert alert-success" style="border-radius:10px;"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>
<div style="margin-bottom:16px;">
  <a href="index.php" style="color:#b498a4;font-size:.88rem;text-decoration:none;">← Back to Members</a>
</div>

<div class="detail-grid">
  <!-- KIRI -->
  <div>
    <div class="dcard">
      <div class="pf-banner" style="<?= $bannerStyle ?>"></div>
      <div class="avatar-top">
        <div class="av-ring frame-<?= htmlspecialchars($card['frame']) ?>">
          <div class="av-inner"><?php if ($card['avatar_url']): ?><img src="<?= htmlspecialchars($card['avatar_url']) ?>" alt=""><?php else: ?><?= htmlspecialchars($card['initials']) ?><?php endif; ?></div>
        </div>
        <div class="av-name"><?= htmlspecialchars($nama) ?></div>
        <div class="av-user">@<?= htmlspecialchars($user['username']) ?></div>
        <span class="lv-pill">Level <?= $lv['level'] ?> · <?= htmlspecialchars($lv['title']) ?></span>
        <?php $stt = trim(($user['status_emoji'] ?? '') . ' ' . ($user['status_text'] ?? '')); if ($stt !== ''): ?>
          <div class="av-status"><?= htmlspecialchars($stt) ?></div>
        <?php endif; ?>
      </div>
      <div class="xp-bar"><i style="width:<?= (int)$lv['pct'] ?>%"></i></div>
      <div class="xp-note"><?= $card['xp'] ?> XP<?= $lv['max'] ? ' · max level' : ' · ' . $lv['to_next'] . ' XP to ' . htmlspecialchars($lv['next_title']) ?></div>
      <div class="mini-stats">
        <div><b><?= (int)$st['read'] ?></b><span>Books read</span></div>
        <div><b><?= (int)$st['reviews'] ?></b><span>Reviews</span></div>
        <div><b><?= (int)$st['streak']['current'] ?></b><span>Day streak</span></div>
      </div>
      <ul class="info-list" style="padding:0;list-style:none;margin:0;">
        <li><span>📧</span><?= htmlspecialchars($user['email']??'-') ?></li>
        <li><span>📱</span><?= htmlspecialchars($user['no_hp']??$user['phone']??'-') ?></li>
        <li><span>🗓</span>Member since <?= htmlspecialchars($st['member_since']) ?></li>
        <li><span>🕒</span><?= $card['last_login'] ? 'Last login ' . date('d M Y, H:i', strtotime($card['last_login'])) : 'Never logged in' ?></li>
        <li><span>🎯</span>Goal <?= $card['goal']['year'] ?>: <?= $card['goal']['done'] ?>/<?= $card['goal']['goal'] ?> books<?= $card['goal']['reached'] ? ' ✅' : '' ?></li>
        <li><span><?= htmlspecialchars($card['arche'][0]) ?></span><?= htmlspecialchars($card['arche'][1]) ?></li>
        <?php if (!empty($user['bio'])): ?>
        <li><span>💬</span><em><?= htmlspecialchars($user['bio']) ?></em></li>
        <?php endif; ?>
      </ul>
      <?php if (!empty($user['fav_quote'])): ?>
        <div class="quote">“<?= htmlspecialchars($user['fav_quote']) ?>”<?= !empty($user['quote_by']) ? ' — ' . htmlspecialchars($user['quote_by']) : '' ?></div>
      <?php endif; ?>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">🏅 Badges (<?= count(array_filter($card['badges'], fn($b)=>$b['got'])) ?>/<?= count($card['badges']) ?>)</div>
      <div class="bdg-grid">
        <?php foreach ($card['badges'] as $b): ?>
          <span class="bdg <?= $b['got'] ? '' : 'off' ?>" title="<?= htmlspecialchars($b['desc']) ?>"><?= $b['icon'] ?> <?= htmlspecialchars($b['name']) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">🛡 Profile Moderation</div>
      <form method="post" class="mod-row" onsubmit="return confirm('Are you sure?')">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
        <button class="mod-btn" name="action" value="remove_avatar" <?= $card['avatar_url'] ? '' : 'disabled' ?>>Remove photo</button>
        <button class="mod-btn" name="action" value="remove_banner" <?= $card['banner_url'] ? '' : 'disabled' ?>>Remove banner</button>
        <button class="mod-btn" name="action" value="clear_texts">Clear bio, status &amp; quote</button>
      </form>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">⭐ Favorite Books (<?= count($favs) ?>/5)</div>
      <?php if (empty($favs)): ?>
        <div style="padding:20px;text-align:center;color:#d5c3cc;font-size:.85rem;">No favorite books yet</div>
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
            <td><?php if ($p['status']==='dikembalikan'): ?><span class="badge bg-success">Returned</span>
                <?php elseif (!empty($p['tgl_kembali']) && $p['tgl_kembali'] < date('Y-m-d')): ?><span class="badge bg-danger">Overdue</span>
                <?php else: ?><span class="badge bg-warning text-dark">Borrowed</span><?php endif; ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <div class="dcard">
      <div class="dcard-hdr">📋 Borrow Requests</div>
      <table class="dt">
        <thead><tr><th>#</th><th>Book Title</th><th>Request Date</th><th>Status</th></tr></thead>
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
