# Online Book Library System
Software Engineering course project (CSCI 2313). Plain PHP and MySQL, no framework.

## Run (XAMPP)
1. Start **MySQL** from the XAMPP control panel.
2. Inside this folder run:

       php -S localhost:8000 -t public

3. Open http://localhost:8000/login.php

The database `online_library` and its tables are created automatically.
Demo librarian: `admin@library.test` / `Admin123!`

If your MySQL root user has a password, set the `DB_PASSWORD` environment variable.

## Test
    php tests/run_tests.php

## Structure
`public/` pages, `src/Control/` business rules, `src/Entity/` data objects, `src/Data/` database.
