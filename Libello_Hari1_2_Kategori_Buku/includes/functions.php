<?php
function fetch_column_safe(PDO $pdo, string $sql, array $params = [], int $default = 0): int {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $value = $stmt->fetchColumn();
        return $value === false ? $default : (int)$value;
    } catch (Throwable $e) {
        return $default;
    }
}

function fetch_all_safe(PDO $pdo, string $sql, array $params = []): array {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        return is_array($rows) ? $rows : [];
    } catch (Throwable $e) {
        return [];
    }
}

/* ════════════════════════════════════════════════════════════════════════════
 *  RATING / ULASAN + PENANDA "SUDAH DIBACA"  (v20)
 * ════════════════════════════════════════════════════════════════════════════ */

/**
 * Pastikan tabel reviews / sudah_dibaca / mau_dibaca ada DAN kolom `id` reviews
 * benar-benar AUTO_INCREMENT + PRIMARY KEY (penyebab umum ulasan gagal disimpan
 * kalau tabel di-import tanpa AUTO_INCREMENT).
 */
function reviews_ensure_schema(PDO $pdo): void {
    static $done = false;
    if ($done) return;

    $pdo->exec("CREATE TABLE IF NOT EXISTS `reviews` (
      `id` int NOT NULL AUTO_INCREMENT,
      `user_id` int DEFAULT NULL,
      `buku_id` int DEFAULT NULL,
      `rating` int DEFAULT NULL,
      `komentar` text,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `buku_id` (`buku_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `sudah_dibaca` (
      `id` int NOT NULL AUTO_INCREMENT,
      `anggota_id` int NOT NULL,
      `buku_id` int NOT NULL,
      `tgl_selesai` date DEFAULT NULL,
      `rating` tinyint DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `mau_dibaca` (
      `id` int NOT NULL AUTO_INCREMENT,
      `anggota_id` int NOT NULL,
      `buku_id` int NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_anggota_buku` (`anggota_id`,`buku_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Perbaiki tabel lama yang `id`-nya bukan AUTO_INCREMENT / tanpa PRIMARY KEY
    foreach (['reviews', 'sudah_dibaca', 'mau_dibaca'] as $tbl) {
        try {
            $st = $pdo->prepare("SELECT EXTRA, COLUMN_KEY FROM information_schema.COLUMNS
                                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = 'id'");
            $st->execute([$tbl]);
            $c = $st->fetch();
            if ($c && stripos((string)$c['EXTRA'], 'auto_increment') === false) {
                if ($c['COLUMN_KEY'] !== 'PRI') {
                    $pdo->exec("ALTER TABLE `$tbl` ADD PRIMARY KEY (`id`)");
                }
                $pdo->exec("ALTER TABLE `$tbl` MODIFY `id` INT NOT NULL AUTO_INCREMENT");
            }
        } catch (Throwable $e) {}
    }

    // Pastikan kolom penting reviews ada (kalau skema lama berbeda)
    foreach (['user_id' => 'INT DEFAULT NULL', 'buku_id' => 'INT DEFAULT NULL', 'rating' => 'INT DEFAULT NULL',
              'komentar' => 'TEXT', 'created_at' => 'TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP'] as $col => $def) {
        try {
            $st = $pdo->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reviews' AND COLUMN_NAME = ?");
            $st->execute([$col]);
            if (!(int)$st->fetchColumn()) $pdo->exec("ALTER TABLE `reviews` ADD COLUMN `$col` $def");
        } catch (Throwable $e) {}
    }
    $done = true;
}

/**
 * Tandai buku "sudah dibaca" untuk anggota (idempotent, tidak menimpa rating yang sudah ada).
 * Dipanggil otomatis saat buku dikembalikan, atau manual oleh user.
 */
function mark_sudah_dibaca(PDO $pdo, int $anggota_id, int $buku_id): void {
    if ($anggota_id <= 0 || $buku_id <= 0) return;
    try {
        reviews_ensure_schema($pdo);
        $pdo->prepare("INSERT INTO sudah_dibaca (anggota_id, buku_id, tgl_selesai) VALUES (?,?,CURDATE())
                       ON DUPLICATE KEY UPDATE tgl_selesai = COALESCE(tgl_selesai, CURDATE())")
            ->execute([$anggota_id, $buku_id]);
        $pdo->prepare("DELETE FROM mau_dibaca WHERE anggota_id = ? AND buku_id = ?")->execute([$anggota_id, $buku_id]);
    } catch (Throwable $e) {}
}

/** Anggota.id berdasarkan session username; fallback lewat users.id → users.username. */
function current_anggota_id(PDO $pdo): int {
    $uname = $_SESSION['username'] ?? '';
    if ($uname === '' && !empty($_SESSION['user_id'])) {
        $st = $pdo->prepare("SELECT username FROM users WHERE id = ?");
        $st->execute([(int)$_SESSION['user_id']]);
        $uname = (string)($st->fetchColumn() ?: '');
    }
    if ($uname === '') return 0;
    $st = $pdo->prepare("SELECT id FROM anggota WHERE username = ? LIMIT 1");
    $st->execute([$uname]);
    return (int)($st->fetchColumn() ?: 0);
}

/** users.id untuk session (kolom reviews.user_id mengacu ke users.id). */
function current_user_id(PDO $pdo): int {
    if (!empty($_SESSION['user_id'])) return (int)$_SESSION['user_id'];
    $uname = $_SESSION['username'] ?? '';
    if ($uname === '') return 0;
    $st = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $st->execute([$uname]);
    return (int)($st->fetchColumn() ?: 0);
}

/**
 * Pastikan kolom `sinopsis` ada di tabel `buku` (aman dipanggil berulang).
 * Cadangan kalau migration_v24.sql belum sempat dijalankan.
 */
function buku_ensure_sinopsis(PDO $pdo): void {
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $has = $pdo->query("SHOW COLUMNS FROM `buku` LIKE 'sinopsis'")->fetch();
        if (!$has) {
            $pdo->exec("ALTER TABLE `buku` ADD COLUMN `sinopsis` TEXT NULL AFTER `cover_image`");
        }
    } catch (Throwable $e) { /* user DB mungkin tak punya hak ALTER — jalankan migration_v24.sql manual */ }
}
