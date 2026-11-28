<?php
// recent_loans_admin.php
// Make sure $recent_loans_admin is populated from your database, e.g.:
// SELECT loans.id, books.title AS book_title, users.name AS user_name, loans.loan_date, loans.due_date, loans.status
// FROM loans
// JOIN books ON loans.book_id = books.id
// JOIN users ON loans.user_id = users.id
// ORDER BY loans.loan_date DESC LIMIT 20
?>

<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        🔄 Recent Loans (All Users)
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Book Title</th>
                    <th>Loan Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_loans_admin)): ?>
                    <?php foreach ($recent_loans_admin as $loan): ?>
                        <tr>
                            <td><?= htmlspecialchars($loan['user_name']) ?></td>
                            <td><?= htmlspecialchars($loan['book_title']) ?></td>
                            <td><?= htmlspecialchars($loan['loan_date']) ?></td>
                            <td><?= htmlspecialchars($loan['due_date']) ?></td>
                            <td>
                                <?php if ($loan['status'] === 'returned'): ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php elseif ($loan['status'] === 'overdue'): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">On Loan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No recent loans found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>