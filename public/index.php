<?php
require __DIR__ . '/../src/bootstrap.php';
$user = requireLogin();

$error = $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = (new LoanManager())->borrow($user->id, (int) ($_POST['book_id'] ?? 0));
    $success = $error ? null : 'Book borrowed. Return it within 14 days.';
}
$keyword = $_GET['q'] ?? '';
$books = (new BookManager())->search($keyword);

pageHeader('Books');
message($success, 'success');
message($error);
?>
<form method="get" class="search">
    <input name="q" value="<?= e($keyword) ?>" placeholder="Search by title or author">
    <button>Search</button>
</form>
<?php if (!$books): ?>
    <p>No books found.</p>
<?php else: ?>
<table>
    <tr><th>Title</th><th>Author</th><th>Available</th><th></th></tr>
    <?php foreach ($books as $book): ?>
    <tr>
        <td><?= e($book->title) ?></td>
        <td><?= e($book->author) ?></td>
        <td><?= $book->availableCopies ?></td>
        <td>
            <form method="post">
                <?= csrfField() ?>
                <input type="hidden" name="book_id" value="<?= $book->id ?>">
                <button <?= $book->isAvailable() ? '' : 'disabled' ?>>Borrow</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; pageFooter(); ?>
