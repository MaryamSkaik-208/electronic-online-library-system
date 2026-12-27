<?php
/** Loads all classes and starts the session. Included by every page. */
foreach (['Data/Database', 'Entity/User', 'Entity/Book', 'Entity/Loan',
          'Control/AuthManager', 'Control/BookManager', 'Control/LoanManager', 'Control/ReportManager',
          'Boundary/layout'] as $file) {
    require_once __DIR__ . "/$file.php";
}
session_start();
