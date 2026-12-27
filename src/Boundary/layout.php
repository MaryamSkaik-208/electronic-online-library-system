<?php
/** Shared page parts and security helpers (boundary layer). */

// Escape text before printing it, to prevent XSS.
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Reject forms that were not sent from our own pages.
function checkCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid request.');
    }
}

function requireLogin(): User
{
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    return new User(...$_SESSION['user']);
}

function pageHeader(string $title): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . '</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header><strong>Online Book Library</strong><nav>';
    if (isset($_SESSION['user'])) {
        $user = new User(...$_SESSION['user']);
        echo '<a href="index.php">Books</a><a href="loans.php">My Loans</a>';
        if ($user->isLibrarian()) {
            echo '<a href="add_book.php">Add Book</a><a href="reports.php">Reports</a>';
        }
        echo '<a href="logout.php">Log out (' . e($user->name) . ')</a>';
    } else {
        echo '<a href="login.php">Log in</a><a href="register.php">Register</a>';
    }
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
}

function message(?string $text, string $type = 'error'): void
{
    if ($text) {
        echo '<p class="' . $type . '">' . e($text) . '</p>';
    }
}

function pageFooter(): void
{
    echo '</main></body></html>';
}
