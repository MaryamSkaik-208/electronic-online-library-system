<?php
require __DIR__ . '/../src/bootstrap.php';
$user = requireLogin();
$manager = new LoanManager();

$error = $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = $manager->returnBook($user->id, (int) ($_POST['loan_id'] ?? 0));
    $success = $error ? null : 'Book returned. Thank you.';
}
$loans = $manager->getActiveLoans($user->id);

pageHeader('My Loans');
message($success, 'success');
message($error);
?>
<?php if (!$loans): ?>
    <p>You have no borrowed books.</p>
<?php else: ?>
<table>
    <tr><th>Book</th><th>Borrowed</th><th>Due</th><th></th></tr>
    <?php foreach ($loans as $loan): ?>
    <tr>
        <td><?= e($loan->bookTitle) ?></td>
        <td><?= e($loan->borrowDate) ?></td>
        <td><?= e($loan->dueDate) ?></td>
        <td>
            <form method="post">
                <?= csrfField() ?>
                <input type="hidden" name="loan_id" value="<?= $loan->id ?>">
                <button>Return</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<h2>Borrowing history</h2>
<table>
    <tr><th>Book</th><th>Borrowed</th><th>Returned</th></tr>
    <?php foreach ($manager->getHistory($user->id) as $loan): ?>
    <tr>
        <td><?= e($loan->bookTitle) ?></td>
        <td><?= e($loan->borrowDate) ?></td>
        <td><?= e($loan->returnDate ?? 'Not yet') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php pageFooter(); ?>
