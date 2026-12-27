<?php
/** Control class: registration and login rules. */
class AuthManager
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Returns null on success, or an error message. */
    public function register(string $name, string $email, string $password): ?string
    {
        $name = trim($name);
        $email = strtolower(trim($email));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter your name and a valid email.';
        }
        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters.';
        }
        $query = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $query->execute([$email]);
        if ($query->fetch()) {
            return 'This email is already registered.';
        }
        // The password is never saved as plain text.
        $insert = $this->db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return null;
    }

    /** Returns the User on success, or null if email or password is wrong. */
    public function login(string $email, string $password): ?User
    {
        $query = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $query->execute([strtolower(trim($email))]);
        $row = $query->fetch(PDO::FETCH_ASSOC);
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return null;
        }
        return new User((int) $row['id'], $row['name'], $row['email'], $row['role']);
    }
}
