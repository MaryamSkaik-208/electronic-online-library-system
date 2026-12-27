<?php
require __DIR__ . '/../src/bootstrap.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $error = (new AuthManager())->register($_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($error === null) {
        header('Location: login.php?registered=1');
        exit;
    }
}

pageHeader('Register');
message($error);
?>
<form method="post" class="card">
    <?= csrfField() ?>
    <label>Name <input name="name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" minlength="8" required></label>
    <button>Create account</button>
</form>
<?php pageFooter(); ?>
