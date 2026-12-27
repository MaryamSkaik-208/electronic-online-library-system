<?php
require __DIR__ . '/../src/bootstrap.php';
$user = requireLogin();
if (!$user->isLibrarian()) {
    http_response_code(403);
    exit('Only the librarian can open this page.');
}

$error = $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = (new BookManager())->addBook($user, $_POST['title'] ?? '', $_POST['author'] ?? '', (int) ($_POST['copies'] ?? 0));
    $success = $error ? null : 'Book added.';
}

pageHeader('Add Book');
message($success, 'success');
message($error);
?>
<form method="post" class="card">
    <?= csrfField() ?>
    <label>Title <input name="title" required></label>
    <label>Author <input name="author" required></label>
    <label>Copies <input type="number" name="copies" min="1" value="1" required></label>
    <button>Add book</button>
</form>
<?php pageFooter(); ?>
