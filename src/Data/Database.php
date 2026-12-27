<?php
/**
 * Database: the only class that opens the database connection.
 * Design pattern: Singleton (one shared connection).
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    // Private constructor: no one can write "new Database()" from outside.
    private function __construct()
    {
        // The default values are the XAMPP settings (user root, empty password).
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $name = getenv('DB_NAME') ?: 'online_library';
        $user = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD') ?: '';

        $this->connection = new PDO("mysql:host=$host;charset=utf8mb4", $user, $password);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->connection->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4");
        $this->connection->exec("USE `$name`");
        // First run: create the tables and the demo data.
        if (!$this->connection->query("SHOW TABLES LIKE 'users'")->fetch()) {
            $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
            $schema = preg_replace('/^--.*$/m', '', $schema);
            foreach (array_filter(array_map('trim', explode(";\n", $schema))) as $statement) {
                $this->connection->exec($statement);
            }
        }
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
