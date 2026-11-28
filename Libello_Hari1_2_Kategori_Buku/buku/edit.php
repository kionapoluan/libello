<?php
require_once '../includes/auth_admin.php';
require_once '../db.php';
require_once '../includes/functions.php';
buku_ensure_sinopsis($pdo);

$page_title = 'Edit Book';
$menu = 'books';
$errors = [];

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$book = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
$book->execute([$id]);
$book = $book->fetch();
if (!$book) { header('Location: index.php?msg=Book+not+found'); exit; }

$categories = $pdo->query("SELECT id, nama AS name FROM kategori ORDER BY nama")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul      = trim($_POST['title'] ?? '');
    $pengarang  = trim($_POST['author'] ?? '');
    $tahun      = $_POST['year'] ?: null;
    $stok       = (int)($_POST['stock'] ?? 0);
    $kategori_id = $_POST['category_id'] ?: null;
    $sinopsis   = mb_substr(trim($_POST['synopsis'] ?? ''), 0, 3000);

    if (!$judul)     $errors[] = 'Book title is required.';
    if (!$pengarang) $errors[] = 'Author is required.';

    // Handle cover image upload
    $cover_image = $book['cover_image'];
    if (!empty($_FILES['cover_image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $filename = 'cover_' . time() . '_' . rand(100,999) . '.' . $ext;
            $dest = '../uploads/covers/' . $filename;
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $dest)) {
                // Delete old cover if exists
                if ($cover_image && file_exists('../uploads/covers/' . $cover_image)) {
                    unlink('../uploads/covers/' . $cover_image);
                }
                $cover_image = $filename;
            }
        }
    }

    if (empty($errors)) {
        $pdo->prepare("UPDATE buku SET judul=?, pengarang=?, tahun=?, stok=?, kategori_id=?, cover_image=?, sinopsis=? WHERE id=?")
            ->execute([$judul, $pengarang, $tahun, $stok, $kategori_id, $cover_image, $sinopsis !== '' ? $sinopsis : null, $id]);
        header("Location: index.php?msg=Book+updated+successfully");
        exit;
    }
}

require_once '../includes/header_admin.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><strong>Edit Book</strong></div>
            <div class="card-body">
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Book Title *</label>
                        <input type="text" name="title" class="form-control"
                               value="<?= htmlspecialchars($_POST['title'] ?? $book['judul']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author *</label>
                        <input type="text" name="author" class="form-control"
                               value="<?= htmlspecialchars($_POST['author'] ?? $book['pengarang']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publication Year</label>
                            <input type="number" name="year" class="form-control" min="1900" max="<?= date('Y') ?>"
                                   value="<?= htmlspecialchars($_POST['year'] ?? $book['tahun']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" min="0"
                                   value="<?= $_POST['stock'] ?? $book['stok'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= (($_POST['category_id'] ?? $book['kategori_id']) == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Synopsis</label>
                        <textarea name="synopsis" class="form-control" rows="5" maxlength="3000"
                                  placeholder="Ringkasan cerita / isi buku (tampil saat buku dibuka di rak)"><?= htmlspecialchars($_POST['synopsis'] ?? ($book['sinopsis'] ?? '')) ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Cover Image</label>
                        <?php if ($book['cover_image']): ?>
                            <div class="mb-2">
                                <img src="../uploads/covers/<?= htmlspecialchars($book['cover_image']) ?>"
                                     style="height:80px;border-radius:6px;object-fit:cover" alt="Current cover">
                                <small class="text-muted d-block mt-1">Current cover — upload new to replace</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
