<?php
/** Control class: reports for the library administrator. */
class ReportManager
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Available and borrowed copies of every book. */
    public function inventory(): array
    {
        return $this->db->query(
            'SELECT b.title, b.available_copies AS available, COUNT(l.id) AS borrowed
             FROM books b LEFT JOIN loans l ON l.book_id = b.id AND l.return_date IS NULL
             GROUP BY b.id, b.title, b.available_copies ORDER BY b.title'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Loans that passed their due date and were not returned. */
    public function overdue(): array
    {
        $query = $this->db->prepare(
            'SELECT u.name, b.title, l.due_date FROM loans l
             JOIN users u ON u.id = l.user_id JOIN books b ON b.id = l.book_id
             WHERE l.return_date IS NULL AND l.due_date < ? ORDER BY l.due_date'
        );
        $query->execute([date('Y-m-d')]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Every member with the number of books he or she holds now. */
    public function members(): array
    {
        return $this->db->query(
            "SELECT u.name, u.email, COUNT(l.id) AS active_loans
             FROM users u LEFT JOIN loans l ON l.user_id = u.id AND l.return_date IS NULL
             WHERE u.role = 'member' GROUP BY u.id, u.name, u.email ORDER BY u.name"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}
