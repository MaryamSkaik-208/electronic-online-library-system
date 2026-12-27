<?php
/** Unit tests without any framework. Run: php tests/run_tests.php */
// A separate test database, so the real data is never touched.
putenv('DB_NAME=online_library_test');
foreach (['Data/Database', 'Entity/User', 'Entity/Book', 'Entity/Loan',
          'Control/AuthManager', 'Control/BookManager', 'Control/LoanManager', 'Control/ReportManager'] as $f) {
    require __DIR__ . "/../src/$f.php";
}
// Start every run with an empty test database.
$db = Database::getInstance()->getConnection();
$db->exec('SET FOREIGN_KEY_CHECKS = 0');
$db->exec('TRUNCATE loans');
$db->exec("DELETE FROM users WHERE role = 'member'");
$db->exec('DELETE FROM books WHERE id > 4');
$db->exec('UPDATE books SET available_copies = IF(id = 1, 3, IF(id = 3, 1, 2))');
$db->exec('SET FOREIGN_KEY_CHECKS = 1');

$passed = $failed = 0;
function check(string $name, bool $ok): void
{
    global $passed, $failed;
    $ok ? $passed++ : $failed++;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
}
$auth = new AuthManager();
$books = new BookManager();
$loans = new LoanManager();

check('Register with valid data', $auth->register('Sara', 'sara@test.com', 'Pass1234') === null);
check('Register with a used email', $auth->register('Sara', 'sara@test.com', 'Pass1234') !== null);
check('Register with a short password', $auth->register('Ali', 'ali@test.com', '123') !== null);
$sara = $auth->login('sara@test.com', 'Pass1234');
check('Log in with correct password', $sara !== null);
check('Log in with wrong password', $auth->login('sara@test.com', 'wrongpass') === null);
check('Search by title', count($books->search('Clean')) === 1);
check('Search with no match', count($books->search('zzz')) === 0);
check('Borrow an available book', $loans->borrow($sara->id, 3) === null);
check('Borrow the same book twice', $loans->borrow($sara->id, 3) !== null);
$auth->register('Omar', 'omar@test.com', 'Pass1234');
$omar = $auth->login('omar@test.com', 'Pass1234');
check('Borrow a book with no copies', $loans->borrow($omar->id, 3) === 'No copies are available.');
$loans->borrow($sara->id, 1);
$loans->borrow($sara->id, 2);
check('Borrow a fourth book', $loans->borrow($sara->id, 4) === 'You already have 3 borrowed books.');
$loanId = $loans->getActiveLoans($sara->id)[0]->id;
check('Return another user\'s loan', $loans->returnBook($omar->id, $loanId) !== null);
check('Return own book', $loans->returnBook($sara->id, $loanId) === null);
$admin = $auth->login('admin@library.test', 'Admin123!');
check('Librarian adds a book', $books->addBook($admin, 'Refactoring', 'Martin Fowler', 2) === null);
check('Member cannot add a book', $books->addBook($sara, 'X', 'Y', 1) !== null);
check('History keeps returned loans', count($loans->getHistory($sara->id)) === 3);
$reports = new ReportManager();
check('Inventory lists every book', count($reports->inventory()) === 5);
check('Members report lists members', count($reports->members()) === 2);
$db->exec("UPDATE loans SET due_date = '2020-01-01' WHERE return_date IS NULL");
check('Overdue report shows late loans', count($reports->overdue()) === 2);
echo PHP_EOL . "Passed: $passed, Failed: $failed" . PHP_EOL;
exit($failed ? 1 : 0);
