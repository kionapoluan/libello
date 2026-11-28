<?php
// cards_admin.php
// Make sure $admin_stats is populated from your database, e.g.:
// SELECT 
//   (SELECT COUNT(*) FROM books) AS total_books,
//   (SELECT COUNT(*) FROM users WHERE role='user') AS total_users,
//   (SELECT COUNT(*) FROM loans) AS total_loans,
//   (SELECT COUNT(*) FROM loans WHERE status='overdue') AS overdue_loans
?>

<div class="row mb-4">
    <!-- Total Books -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">📚 Total Books</h5>
                <p class="card-text fs-4">
                    <?= htmlspecialchars($admin_stats['total_books'] ?? 0) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">👥 Total Users</h5>
                <p class="card-text fs-4">
                    <?= htmlspecialchars($admin_stats['total_users'] ?? 0) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Total Loans -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">🔄 Total Loans</h5>
                <p class="card-text fs-4">
                    <?= htmlspecialchars($admin_stats['total_loans'] ?? 0) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Overdue Loans -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">⚠️ Overdue Loans</h5>
                <p class="card-text fs-4 text-danger">
                    <?= htmlspecialchars($admin_stats['overdue_loans'] ?? 0) ?>
                </p>
            </div>
        </div>
    </div>
</div>
