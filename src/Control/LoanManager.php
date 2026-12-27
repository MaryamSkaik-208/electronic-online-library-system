<?php
/** Control class: borrowing and returning books. */
class LoanManager
{
    private const MAX_ACTIVE_LOANS = 3;
    private const LOAN_DAYS = 14;
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Returns null on success, or an error message. */
    public function borrow(int $userId, int $bookId): ?string
    {
        $active = $this->getActiveLoans($userId);
        if (count($active) >= self::MAX_ACTIVE_LOANS) {
            return 'You already have 3 borrowed books.';
        }
        $query = $this->db->prepare('SELECT 1 FROM loans WHERE user_id = ? AND book_id = ? AND return_date IS NULL');
        $query->execute([$userId, $bookId]);
        if ($query->fetch()) {
            return 'You already borrowed this book.';
        }
        // Transaction: both changes are saved together, or none of them.
        $this->db->beginTransaction();
        $update = $this->db->prepare(
            'UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0'
        );
        $update->execute([$bookId]);
        if ($update->rowCount() === 0) {
            $this->db->rollBack();
            return 'No copies are available.';
        }
        $insert = $this->db->prepare('INSERT INTO loans (user_id, book_id, borrow_date, due_date) VALUES (?, ?, ?, ?)');
        $insert->execute([$userId, $bookId, date('Y-m-d'), date('Y-m-d', strtotime('+' . self::LOAN_DAYS . ' days'))]);
        $this->db->commit();
        return null;
    }

    /** Returns null on success, or an error message. */
    public function returnBook(int $userId, int $loanId): ?string
    {
        $query = $this->db->prepare('SELECT book_id FROM loans WHERE id = ? AND user_id = ? AND return_date IS NULL');
        $query->execute([$loanId, $userId]);
        $bookId = $query->fetchColumn();
        if ($bookId === false) {
            return 'This loan was not found.';
        }
        $this->db->beginTransaction();
        $this->db->prepare('UPDATE loans SET return_date = ? WHERE id = ?')->execute([date('Y-m-d'), $loanId]);
        $this->db->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id = ?')->execute([$bookId]);
        $this->db->commit();
        return null;
    }

    /** @return Loan[] all loans of the user, newest first (borrowing history) */
    public function getHistory(int $userId): array
    {
        $query = $this->db->prepare(
            'SELECT loans.*, books.title FROM loans JOIN books ON books.id = loans.book_id
             WHERE loans.user_id = ? ORDER BY loans.id DESC'
        );
        $query->execute([$userId]);
        $loans = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $loans[] = new Loan((int) $row['id'], $row['title'], $row['borrow_date'], $row['due_date'], $row['return_date']);
        }
        return $loans;
    }

    /** @return Loan[] books the user has not returned yet */
    public function getActiveLoans(int $userId): array
    {
        $query = $this->db->prepare(
            'SELECT loans.*, books.title FROM loans JOIN books ON books.id = loans.book_id
             WHERE loans.user_id = ? AND loans.return_date IS NULL ORDER BY loans.id'
        );
        $query->execute([$userId]);
        $loans = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $loans[] = new Loan((int) $row['id'], $row['title'], $row['borrow_date'], $row['due_date'], $row['return_date']);
        }
        return $loans;
    }
}
