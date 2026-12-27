<?php
require __DIR__ . '/../src/bootstrap.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $user = (new AuthManager())->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($user) {
        session_regenerate_id(true); // protects against session fixation
        $_SESSION['user'] = [$user->id, $user->name, $user->email, $user->role];
        header('Location: index.php');
        exit;
    }
    $error = 'Wrong email or password.';
}

pageHeader('Log in');
message(isset($_GET['registered']) ? 'Account created. You can log in now.' : null, 'success');
message($error);
?>
<form method="post" class="card">
    <?= csrfField() ?>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Log in</button>
</form>
<?php pageFooter(); ?>
