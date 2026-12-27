<?php
require __DIR__ . '/../src/bootstrap.php';
$user = requireLogin();
if (!$user->isLibrarian()) {
    http_response_code(403);
    exit('Only the librarian can open this page.');
}
$reports = new ReportManager();

function reportTable(string $title, array $headings, array $rows): void
{
    echo '<h2>' . e($title) . '</h2>';
    if (!$rows) {
        echo '<p>Nothing to show.</p>';
        return;
    }
    echo '<table><tr>';
    foreach ($headings as $heading) {
        echo '<th>' . e($heading) . '</th>';
    }
    echo '</tr>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . e((string) $value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}

pageHeader('Reports');
reportTable('Inventory', ['Book', 'Available', 'Borrowed'], $reports->inventory());
reportTable('Overdue books', ['Member', 'Book', 'Due date'], $reports->overdue());
reportTable('Members', ['Name', 'Email', 'Books held'], $reports->members());
pageFooter();
