<?php
/** Control class: searching and adding books. */
class BookManager
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @return Book[] books whose title or author contains the keyword */
    public function search(string $keyword = ''): array
    {
        $like = '%' . trim($keyword) . '%';
        $query = $this->db->prepare('SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY title');
        $query->execute([$like, $like]);
        $books = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $books[] = new Book((int) $row['id'], $row['title'], $row['author'], (int) $row['available_copies']);
        }
        return $books;
    }

    /** Only a librarian can add a book. Returns null on success. */
    public function addBook(User $user, string $title, string $author, int $copies): ?string
    {
        if (!$user->isLibrarian()) {
            return 'Only the librarian can add books.';
        }
        if (trim($title) === '' || trim($author) === '' || $copies < 1) {
            return 'Please enter a title, an author and at least one copy.';
        }
        $insert = $this->db->prepare('INSERT INTO books (title, author, available_copies) VALUES (?, ?, ?)');
        $insert->execute([trim($title), trim($author), $copies]);
        return null;
    }
}
