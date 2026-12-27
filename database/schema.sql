CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'member'
);
CREATE TABLE books (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(200) NOT NULL,
    author           VARCHAR(150) NOT NULL,
    available_copies INT UNSIGNED NOT NULL
);
CREATE TABLE loans (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    book_id     INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date    DATE NOT NULL,
    return_date DATE NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);
-- Demo librarian account: admin@library.test / Admin123!
INSERT INTO users (name, email, password_hash, role) VALUES
('Librarian', 'admin@library.test', '$2y$10$C7FHYGJ72ZwcpB4HU53/FOCVYyAEeSyPbEAnvTMJATtvJLDpuq8.y', 'librarian');
INSERT INTO books (title, author, available_copies) VALUES
('Software Engineering', 'Ian Sommerville', 3),
('Clean Code', 'Robert C. Martin', 2),
('Introduction to Algorithms', 'Thomas H. Cormen', 1),
('Database System Concepts', 'Abraham Silberschatz', 2);
