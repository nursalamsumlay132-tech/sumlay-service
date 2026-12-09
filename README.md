# Service Information System

- **System Name:** Service Information System
- **Database Name:** `service_db`
- **Main Table:** `services`

## Setup & Import Steps
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`), select **Import**, and upload `database.sql` (or run `../../database/import-all-case-studies.sql` for all 5 systems).
3. Verify database credentials in `config.php` (`$dbHost = '127.0.0.1'`, `$dbName = 'service_db'`, `$dbUser = 'root'`, `$dbPass = ''`).
4. Open the application at: `http://localhost/WST/websites/sumlay/mini-projects/service-system/index.php` (or `http://localhost/sumlay/mini-projects/service-system/index.php` when deployed standalone).
