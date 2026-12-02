<?php
require_once '../includes/auth_admin.php';
require_once '../db.php';

$judul_halaman = 'Data Members';
$menu = 'anggota';

require_once '../includes/header_admin.php';

$search = $_GET['q'] ?? '';
$list = [];
try {
    $stmt = $pdo->prepare("
        SELECT u.*,
            (SELECT COUNT(*) FROM pinjam p JOIN anggota a ON p.anggota_id = a.id WHERE a.username = u.username) AS total_pinjam,
            (SELECT COUNT(*) FROM favorit_buku f WHERE f.user_id = u.id) AS total_favorit,
            (SELECT COUNT(*) FROM pinjam_request pr WHERE pr.user_id = u.id AND pr.status = 'pending') AS pending_request
        FROM users u
        WHERE u.role = 'user' AND (u.nama LIKE ? OR u.username LIKE ? OR u.email LIKE ?)
        ORDER BY u.nama
    ");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    $list = $stmt->fetchAll();
} catch (Exception $e) {
    echo '<div class="alert alert-danger">Error: '.htmlspecialchars($e->getMessage()).'</div>';
}
?>

<style>
/* --- THEME COLORS (BROWN AESTHETIC) --- */
:root {
    --primary-brown: #6B3F28; /* Cokelat Tua */
    --accent-brown: #8B5E3C;  /* Cokelat Muda */
    --bg-light: #F9F5F2;      /* Krem Background */
    --card-shadow: rgba(107, 63, 40, 0.12);
}

.member-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 4px;
}

.member-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 15px var(--card-shadow);
    overflow: hidden;
    transition: .25s;
    display: flex;
    flex-direction: column; /* BIAR TINGGI KARTU BISA FLEXIBEL TAPI TETAP RAPI */
    height: 100%; /* SAMA RATA TINGGINYA */
}

.member-card:hover {
    box-shadow: 0 8px 25px rgba(107, 63, 40, 0.2);
    transform: translateY(-4px);
}

.mc-header {
    background: linear-gradient(135deg, var(--primary-brown), var(--accent-brown));
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.mc-avatar {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
}

.mc-name { color: #fff; font-weight: 700; font-size: .98rem; }
.mc-username { color: rgba(255, 255, 255, 0.8); font-size: .78rem; margin-top: 2px; }

.mc-body {
    padding: 18px;
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* BIAR BODY NARIK KE ATAS */
}

.mc-info-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .82rem;
    color: #5d4037;
    margin-bottom: 8px;
}

.mc-stats {
    display: flex;
    gap: 10px;
    margin: 15px 0;
    padding: 12px 0;
    border-top: 1px dashed #d7ccc8;
    border-bottom: 1px dashed #d7ccc8;
}

.mc-stat { flex: 1; text-align: center; }
.mc-stat .val { font-size: 1.2rem; font-weight: 800; color: var(--primary-brown); }
.mc-stat .lbl { font-size: .65rem; color: #8d6e63; text-transform: uppercase; font-weight: 700; }

.mc-fav {
    margin-top: 5px;
    margin-bottom: 15px;
    min-height: 80px; /* JAGA BIAR JARAK TETAP KONSISTEN MESKIPUN BUKU DIKIT */
}

.mc-fav-title { font-size: .72rem; font-weight: 800; color: var(--accent-brown); text-transform: uppercase; margin-bottom: 8px; display: flex; align-items: center; gap: 4px; }
.mc-fav-item { font-size: .78rem; color: #4e342e; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
.mc-fav-item .star { color: #d4a017; font-size: .75rem; }

.mc-actions {
    display: flex;
    gap: 10px;
    margin-top: auto; /* TOMBOL AKAN SELALU DI PALING BAWAH */
}

.mc-btn {
    flex: 1;
    padding: 9px;
    border: none;
    border-radius: 10px;
    font-size: .8rem;
    font-weight: 700;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: .2s;
}

.mc-btn-detail { background: #efebe9; color: var(--primary-brown); }
.mc-btn-detail:hover { background: var(--primary-brown); color: #fff; }

.mc-btn-del { background: #fbe9e7; color: #d84315; }
.mc-btn-del:hover { background: #d84315; color: #fff; }

.badge-pending {
    background: #fff3cd; color: #856404; border: 1px solid #ffeeba;
    padding: 2px 8px; border-radius: 10px; font-size: .65rem; font-weight: 700;
}

/* --- SEARCH BAR BROWN STYLE --- */
.search-bar {
    background: #fff; border-radius: 14px; padding: 18px 22px;
    box-shadow: 0 4px 15px var(--card-shadow); margin-bottom: 25px;
    display: flex; gap: 12px; align-items: center;
}

.search-input {
    flex: 1; padding: 10px 15px; border: 2px solid #efebe9;
    border-radius: 10px; outline: none; transition: .2s;
}

.search-input:focus { border-color: var(--accent-brown); }

.search-btn {
    padding: 10px 25px; background: var(--primary-brown);
    color: #fff; border: none; border-radius: 10px; font-weight: 700; cursor: pointer;
}

.total-badge {
    background: #efebe9; color: var(--primary-brown);
    padding: 6px 14px; border-radius: 20px; font-size: .85rem; font-weight: 700;
}
</style>

<?php if (isset($_GET['message'])): ?>
    <div class="alert alert-success" style="background:#d4edda; color:#155724; border-radius:10px; padding:15px; margin-bottom:20px;">
        <?= htmlspecialchars($_GET['message']) ?>
    </div>
<?php endif; ?>

<div class="search-bar">
    <form method="GET" style="display:flex; gap:10px; flex:1; flex-wrap:wrap;">
        <input type="text" name="q" class="search-input" placeholder="Search nama, username, atau email..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="search-btn">Search</button>
        <?php if ($search): ?>
            <a href="index.php" class="mc-btn mc-btn-detail" style="flex:none; padding:10px 15px;">✕ Reset</a>
        <?php endif; ?>
    </form>
    <span class="total-badge">👥 <?= count($list) ?> Members</span>
</div>

<?php if (empty($list)): ?>
    <div style="text-align:center; padding:80px; color:#a1887f;">
        <div style="font-size:4rem; margin-bottom:15px;">🤎</div>
        <p style="font-weight:600;">Member tidak ditemukan.</p>
    </div>
<?php else: ?>
    <div class="member-grid">
        <?php foreach ($list as $m):
            $nama = $m['nama'] ?? $m['username'];
            $inisial = strtoupper(substr($nama, 0, 1));
            if(strpos($nama, ' ') !== false) {
                $words = explode(' ', $nama);
                $inisial = strtoupper($words[0][0] . $words[1][0]);
            }

            $favsStmt = $pdo->prepare("SELECT b.judul FROM favorit_buku f JOIN buku b ON f.buku_id=b.id WHERE f.user_id=? LIMIT 3");
            $favsStmt->execute([$m['id']]);
            $favs = $favsStmt->fetchAll();
        ?>
        <div class="member-card">
            <div class="mc-header">
                <div class="mc-avatar"><?= htmlspecialchars($inisial) ?></div>
                <div style="overflow:hidden;">
                    <div class="mc-name" style="white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">
                        <?= htmlspecialchars($nama) ?>
                        <?php if ($m['pending_request'] > 0): ?>
                            <span class="badge-pending">⏳ <?= $m['pending_request'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mc-username">@<?= htmlspecialchars($m['username']) ?></div>
                </div>
            </div>
            
            <div class="mc-body">
                <div class="mc-info-row"><span>📧</span> <?= htmlspecialchars($m['email'] ?: '-') ?></div>
                <div class="mc-info-row"><span>📱</span> <?= htmlspecialchars($m['no_hp'] ?: '-') ?></div>
                
                <div class="mc-stats">
                    <div class="mc-stat"><div class="val"><?= $m['total_pinjam'] ?></div><div class="lbl">Loans</div></div>
                    <div class="mc-stat"><div class="val"><?= $m['total_favorit'] ?></div><div class="lbl">Favorit</div></div>
                    <div class="mc-stat"><div class="val"><?= $m['pending_request'] ?></div><div class="lbl">Pending</div></div>
                </div>

                <div class="mc-fav">
                    <div class="mc-fav-title">⭐ Buku Favorit</div>
                    <?php if (empty($favs)): ?>
                        <div style="font-size:.75rem; color:#bcaaa4; font-style:italic;">Belum ada favorit</div>
                    <?php else: ?>
                        <?php foreach ($favs as $fav): ?>
                            <div class="mc-fav-item" title="<?= htmlspecialchars($fav['judul']) ?>">
                                <span class="star">★</span> 
                                <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    <?= htmlspecialchars($fav['judul']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($m['total_favorit'] > 3): ?>
                            <div style="font-size:.7rem; color:#8d6e63; margin-left:14px; font-weight:600;">
                                +<?= $m['total_favorit'] - 3 ?> lainnya...
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="mc-actions">
                    <a href="detail.php?id=<?= $m['id'] ?>" class="mc-btn mc-btn-detail">👁 Detail</a>
                    <a href="delete.php?id=<?= $m['id'] ?>" class="mc-btn mc-btn-del" 
                       onclick="return confirm('Hapus member <?= htmlspecialchars($m['username']) ?>?')">🗑 Delete</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>