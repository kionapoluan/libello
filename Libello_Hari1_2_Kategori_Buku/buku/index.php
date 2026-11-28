<?php
require_once '../includes/auth_admin.php';
require_once '../db.php';

$page_title    = 'Book Management';
$judul_halaman = 'Book Management';
$menu          = 'books';

// --- Handle POST actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete_book') {
        $id = (int)$_POST['book_id'];
        $pdo->prepare("DELETE FROM buku WHERE id = ?")->execute([$id]);
        header('Location: index.php?msg=Book+deleted+successfully');
        exit;
    }

    if ($action === 'add_category') {
        $name = trim($_POST['category_name'] ?? '');
        if ($name) {
            $pdo->prepare("INSERT INTO kategori (nama) VALUES (?)")->execute([$name]);
        }
        header('Location: index.php?msg=Category+added+successfully');
        exit;
    }

    if ($action === 'delete_category') {
        $id = (int)$_POST['category_id'];
        $pdo->prepare("DELETE FROM kategori WHERE id = ?")->execute([$id]);
        header('Location: index.php?msg=Category+deleted');
        exit;
    }

    header('Location: index.php');
    exit;
}

// --- Fetch data ---
$search     = trim($_GET['search'] ?? '');
$filter_cat = (int)($_GET['cat'] ?? 0);
$page       = max(1, (int)($_GET['page'] ?? 1));
$per_page   = 12;

$where  = "WHERE 1=1";
$params = [];

if ($search) {
    $where   .= " AND (b.judul LIKE ? OR b.pengarang LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter_cat) {
    $where   .= " AND b.kategori_id = ?";
    $params[] = $filter_cat;
}

$total_stmt = $pdo->prepare("SELECT COUNT(*) FROM buku b $where");
$total_stmt->execute($params);
$total_books = (int)$total_stmt->fetchColumn();
$total_pages = max(1, ceil($total_books / $per_page));
$offset      = ($page - 1) * $per_page;

$books_stmt = $pdo->prepare("
    SELECT b.id, b.judul AS title, b.pengarang AS author,
           b.tahun AS year, b.stok AS stock, b.cover_image,
           k.nama AS category_name
    FROM buku b
    LEFT JOIN kategori k ON b.kategori_id = k.id
    $where
    ORDER BY b.id DESC
    LIMIT $per_page OFFSET $offset
");
$books_stmt->execute($params);
$books = $books_stmt->fetchAll();

$categories = $pdo->query("SELECT id, nama AS name FROM kategori ORDER BY nama")->fetchAll();

$pastel = ['#c8b8d8','#f8d7da','#b8d4e8','#d4e8c8','#f5e6c8',
           '#e8c8d4','#c8e8e8','#d4c8e8','#f8e8c8','#c8e8d4',
           '#b8d4f8','#f8c8d4','#e8d4c8'];

require_once '../includes/header_admin.php';
?>
<style>
:root{--br-dark:#4A2E1A;--br-main:#6B3F28;--br-mid:#8B5E3C;--br-light:#C8A97E;--br-cream:#F5ECD7;--br-hover:#7A4830}
.page-actions{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;align-items:center}
.btn-br{background:linear-gradient(135deg,var(--br-main),var(--br-mid));color:#fff;border:none;border-radius:8px;padding:8px 18px;font-weight:700;cursor:pointer;text-decoration:none;font-size:.88rem;transition:.2s;display:inline-block}
.btn-br:hover{background:linear-gradient(135deg,var(--br-hover),var(--br-main));color:#fff;transform:translateY(-1px)}
.search-bar{display:flex;gap:8px;flex:1;min-width:220px}
.search-bar input,.search-bar select{border:1.5px solid var(--br-light);border-radius:8px;padding:7px 12px;font-size:.88rem;outline:none;transition:border-color .2s}
.search-bar input:focus,.search-bar select:focus{border-color:var(--br-main)}
.search-bar button{background:var(--br-main);color:#fff;border:none;border-radius:8px;padding:7px 16px;cursor:pointer;font-weight:700}
.book-stats{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.bstat{background:#fff;border-radius:12px;padding:12px 20px;box-shadow:0 2px 10px rgba(0,0,0,.07);font-size:.85rem;color:#666}
.bstat strong{color:var(--br-main);font-size:1.1rem}
.books-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:16px;margin-bottom:24px}
.book-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08);transition:.2s;display:flex;flex-direction:column}
.book-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.12)}
.book-cover{height:160px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.book-cover img{width:100%;height:100%;object-fit:cover}
.book-cover-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:rgba(255,255,255,.9);padding:10px;text-align:center;line-height:1.4}
.book-cover::after{content:'';position:absolute;top:0;left:0;bottom:0;width:6px;background:rgba(0,0,0,.15);z-index:1}
.book-info{padding:12px 14px;flex:1;display:flex;flex-direction:column;gap:3px}
.book-title{font-weight:700;font-size:.88rem;color:#2c3e50;line-height:1.35;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.book-author{font-size:.77rem;color:#888}
.book-meta{display:flex;gap:6px;flex-wrap:wrap;margin-top:4px}
.badge-cat{background:var(--br-cream);color:var(--br-dark);font-size:.67rem;padding:2px 8px;border-radius:10px;font-weight:600}
.badge-stock{font-size:.67rem;padding:2px 8px;border-radius:10px;font-weight:700}
.badge-stock.in{background:#d4edda;color:#155724}
.badge-stock.out{background:#f8d7da;color:#721c24}
.book-actions{display:flex;gap:6px;padding:0 14px 12px}
.btn-edit{flex:1;background:var(--br-cream);color:var(--br-dark);border:1.5px solid var(--br-light);border-radius:7px;padding:6px;font-size:.78rem;font-weight:700;cursor:pointer;text-align:center;text-decoration:none;transition:.15s;display:flex;align-items:center;justify-content:center}
.btn-edit:hover{background:var(--br-light);color:#fff}
.btn-del{background:#fff0f0;color:#c0392b;border:1.5px solid #f5c6cb;border-radius:7px;padding:6px 10px;font-size:.78rem;font-weight:700;cursor:pointer;transition:.15s}
.btn-del:hover{background:#c0392b;color:#fff}
.empty-state{text-align:center;padding:48px 24px;color:#aaa}
.empty-state .empty-icon{font-size:3rem;margin-bottom:12px}
.pagination-wrap{display:flex;justify-content:center;gap:6px;flex-wrap:wrap;margin-top:8px}
.pg-btn{min-width:36px;height:36px;border-radius:8px;border:1.5px solid var(--br-light);background:#fff;color:var(--br-main);font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.85rem;text-decoration:none;transition:.15s}
.pg-btn:hover,.pg-btn.active{background:var(--br-main);color:#fff;border-color:var(--br-main)}
.pg-btn.disabled{opacity:.4;pointer-events:none}
.cat-panel{background:#fff;border-radius:14px;padding:18px;box-shadow:0 2px 12px rgba(0,0,0,.07);margin-bottom:20px}
.cat-panel h6{font-weight:700;color:var(--br-dark);margin-bottom:12px;font-size:.9rem}
.cat-chips{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.cat-chip{display:flex;align-items:center;gap:5px;background:var(--br-cream);color:var(--br-dark);border-radius:20px;padding:4px 12px;font-size:.8rem;font-weight:600}
.cat-del-btn{background:none;border:none;padding:0;cursor:pointer;color:#c0392b;font-weight:700;font-size:.8rem;line-height:1}
.cat-del-btn:hover{color:#e74c3c}
.cat-add-row{display:flex;gap:8px}
.cat-add-row input{flex:1;border:1.5px solid var(--br-light);border-radius:8px;padding:7px 12px;font-size:.85rem;outline:none}
.cat-add-row input:focus{border-color:var(--br-main)}
.cat-add-row button{background:var(--br-main);color:#fff;border:none;border-radius:8px;padding:7px 16px;font-weight:700;cursor:pointer;transition:.2s}
.cat-add-row button:hover{background:var(--br-hover)}
.msg-banner{background:#d4edda;color:#155724;border-radius:10px;padding:10px 18px;margin-bottom:16px;font-size:.88rem}
.del-modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center}
.del-modal.show{display:flex}
.del-modal-box{background:#fff;border-radius:16px;padding:28px 32px;max-width:380px;width:90%;text-align:center;box-shadow:0 16px 48px rgba(0,0,0,.2)}
.del-modal-box h5{color:#2c3e50;margin-bottom:8px}
.del-modal-box p{color:#888;font-size:.88rem;margin-bottom:20px}
.del-modal-actions{display:flex;gap:10px;justify-content:center}
.del-modal-actions .btn-cancel-del{background:#f0f0f0;color:#555;border:none;border-radius:8px;padding:9px 22px;font-weight:700;cursor:pointer}
.del-modal-actions .btn-confirm-del{background:#c0392b;color:#fff;border:none;border-radius:8px;padding:9px 22px;font-weight:700;cursor:pointer}
</style>

<?php if (!empty($_GET['msg'])): ?>
<div class="msg-banner">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<!-- Category Panel -->
<div class="cat-panel">
  <h6>📂 Book Categories</h6>
  <div class="cat-chips">
    <?php foreach ($categories as $c): ?>
    <span class="cat-chip">
      <?= htmlspecialchars($c['name']) ?>
      <form method="POST" style="display:inline" onsubmit="return confirm('Delete category: <?= htmlspecialchars(addslashes($c['name'])) ?>?')">
        <input type="hidden" name="action" value="delete_category">
        <input type="hidden" name="category_id" value="<?= $c['id'] ?>">
        <button type="submit" class="cat-del-btn">✕</button>
      </form>
    </span>
    <?php endforeach; ?>
    <?php if (empty($categories)): ?><span style="color:#aaa;font-size:.8rem">No categories yet</span><?php endif; ?>
  </div>
  <form method="POST" class="cat-add-row">
    <input type="hidden" name="action" value="add_category">
    <input type="text" name="category_name" placeholder="New category name…" required>
    <button type="submit">+ Add Category</button>
  </form>
</div>

<!-- Page Actions -->
<div class="page-actions">
  <form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Search title or author…" value="<?= htmlspecialchars($search) ?>">
    <select name="cat">
      <option value="">All Categories</option>
      <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $filter_cat===(int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">🔍 Search</button>
  </form>
  <a href="add.php" class="btn-br">+ Add Book</a>
</div>

<!-- Stats -->
<div class="book-stats">
  <div class="bstat">Total Books: <strong><?= $total_books ?></strong></div>
  <div class="bstat">Page <strong><?= $page ?></strong> of <?= $total_pages ?></div>
  <div class="bstat">Categories: <strong><?= count($categories) ?></strong></div>
</div>

<!-- Books Grid -->
<?php if (empty($books)): ?>
<div class="empty-state">
  <div class="empty-icon">📚</div>
  <p>No books found<?= $search ? ' for "'.htmlspecialchars($search).'"' : '' ?>.</p>
  <a href="add.php" class="btn-br" style="margin-top:10px">+ Add First Book</a>
</div>
<?php else: ?>
<div class="books-grid">
  <?php foreach ($books as $b):
    $color = $pastel[$b['id'] % count($pastel)];
    $cover = !empty($b['cover_image']) ? '../uploads/covers/' . $b['cover_image'] : '';
  ?>
  <div class="book-card">
    <div class="book-cover" style="background:<?= $color ?>">
      <?php if ($cover): ?>
        <img src="<?= htmlspecialchars($cover) ?>" alt="">
      <?php else: ?>
        <div class="book-cover-ph"><?= htmlspecialchars($b['title']) ?></div>
      <?php endif; ?>
    </div>
    <div class="book-info">
      <div class="book-title"><?= htmlspecialchars($b['title']) ?></div>
      <div class="book-author"><?= htmlspecialchars($b['author']) ?></div>
      <div class="book-meta">
        <?php if ($b['category_name']): ?>
          <span class="badge-cat"><?= htmlspecialchars($b['category_name']) ?></span>
        <?php endif; ?>
        <span class="badge-stock <?= $b['stock'] > 0 ? 'in' : 'out' ?>">
          <?= $b['stock'] > 0 ? "Stock: {$b['stock']}" : 'Out of Stock' ?>
        </span>
      </div>
    </div>
    <div class="book-actions">
      <a href="edit.php?id=<?= $b['id'] ?>" class="btn-edit">✏️ Edit</a>
      <button class="btn-del" onclick="confirmDelete(<?= $b['id'] ?>, '<?= htmlspecialchars(addslashes($b['title'])) ?>')">🗑</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if ($total_pages > 1):
  $qs = http_build_query(['search' => $search, 'cat' => $filter_cat]);
?>
<div class="pagination-wrap">
  <a href="?<?= $qs ?>&page=<?= max(1,$page-1) ?>" class="pg-btn <?= $page<=1?'disabled':'' ?>">‹</a>
  <?php for($i=max(1,$page-2);$i<=min($total_pages,$page+2);$i++): ?>
    <a href="?<?= $qs ?>&page=<?= $i ?>" class="pg-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
  <?php endfor; ?>
  <a href="?<?= $qs ?>&page=<?= min($total_pages,$page+1) ?>" class="pg-btn <?= $page>=$total_pages?'disabled':'' ?>">›</a>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Delete Modal -->
<div class="del-modal" id="delModal">
  <div class="del-modal-box">
    <h5>🗑 Delete Book</h5>
    <p>Are you sure you want to delete <strong id="delBookTitle"></strong>?<br>This action cannot be undone.</p>
    <form method="POST" id="delForm">
      <input type="hidden" name="action" value="delete_book">
      <input type="hidden" name="book_id" id="delBookId">
      <div class="del-modal-actions">
        <button type="button" class="btn-cancel-del" onclick="closeDelModal()">Cancel</button>
        <button type="submit" class="btn-confirm-del">Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function confirmDelete(id, title) {
  document.getElementById('delBookId').value = id;
  document.getElementById('delBookTitle').textContent = title;
  document.getElementById('delModal').classList.add('show');
}
function closeDelModal() {
  document.getElementById('delModal').classList.remove('show');
}
document.getElementById('delModal').addEventListener('click', function(e) {
  if (e.target === this) closeDelModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDelModal();
});
</script>

<?php require_once '../includes/footer.php'; ?>
