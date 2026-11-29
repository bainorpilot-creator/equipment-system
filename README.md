Equipment Information System

Case study 1 | Bainor Usman Pilot, BSIT 3rd Year, CETC

A school laboratory keeps its equipment inventory on paper. This system lets the technician find equipment, correct its brand or storage location, and update the number of units owned.

Details

- Database: `equipment_db`
- Table: `equipment`
- Fields: equipment_name, brand, storage_location, quantity
- Rule: All fields are required. Quantity is a whole number of 0 or more (0 is valid).

Features

Create, list, view, edit and delete. Changes use POST and PDO prepared statements, and output is escaped. An invalid or missing ID shows "Record not found".

How to run

1. Put the `equipment-system` folder in `C:\xampp\htdocs`.
2. Start Apache and MySQL in XAMPP, then import `database.sql` in phpMyAdmin (`http://localhost/phpmyadmin`).
3. Check `config.php` (XAMPP default: user `root`, empty password).
4. Open `http://localhost/equipment-system/`

Files

- `index.php`: list of records
- `create.php`, `view.php`, `edit.php`, `delete.php`
- `config.php`: database connection
- `database.sql`: creates the database, table and sample records