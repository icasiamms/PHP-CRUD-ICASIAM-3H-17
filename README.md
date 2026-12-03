# Student Information Management System (PHP CRUD)

A web-based Student Information Management System (SIMS) built with PHP, MySQL, HTML, CSS and Bootstrap. It supports all four database operations: **Create**, **Read** (with search), **Update** and **Delete**.

## Group information

| | |
|---|---|
| Group number | _fill in_ |
| Section | _fill in_ |
| GitHub repository | https://github.com/YOUR-USERNAME/PHP-CRUD-GROUP-SECTION-GROUPNUMBER |

## Member and responsibilities

This group has **one member**, **Icasiam, Marc S.**, who completed all four parts.

| Part | Responsibility | Files | Done by |
|---|---|---|---|
| Part 1 | Database design and CREATE | `database.sql`, `db.php`, `create.php`, `add.php` | Icasiam, Marc S. |
| Part 2 | READ and SEARCH | `index.php`, `read.php`, `search.php` | Icasiam, Marc S. |
| Part 3 | UPDATE | `edit.php`, `update.php` | Icasiam, Marc S. |
| Part 4 | DELETE and integration | `delete.php`, `includes/`, `assets/`, `TESTING.md` | Icasiam, Marc S. |

## Technologies used

- PHP 8 with PDO (prepared statements)
- MySQL / MariaDB (XAMPP)
- HTML5, CSS3, Bootstrap 5.3.3 (stored locally in `assets/css`)
- JavaScript (form validation and alerts)
- Git and GitHub

## Project structure

```
php-crud/
├── index.php            Main page: list and search students (Part 2)
├── read.php             SELECT queries used by index.php (Part 2)
├── search.php           Search form handler (Part 2)
├── db.php               PDO connection + e() helper (Part 1)
├── database.sql         Database, table and sample records (Part 1)
├── create.php           Add Student form (Part 1)
├── add.php              INSERT handler (Part 1)
├── edit.php             Edit Student form (Part 3)
├── update.php           UPDATE handler (Part 3)
├── delete.php           DELETE handler (Part 4)
├── includes/
│   ├── header.php       Shared navbar and <head> (Part 4)
│   └── footer.php       Shared footer (Part 4)
├── assets/
│   ├── css/style.css    Shared styles
│   ├── css/bootstrap.min.css
│   └── js/script.js     Form validation and alert helpers
├── screenshots/         Proof of each CRUD operation
├── TESTING.md           Test cases and results (Part 4)
└── README.md
```

## Database installation

1. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Go to http://localhost/phpmyadmin.
3. Click the **Import** tab, choose `database.sql`, and click **Go**.
   (Or open the **SQL** tab, paste the contents of `database.sql`, and click **Go**.)
4. Run `SELECT * FROM students;` to check that three sample records appear.

The database is named `student_management` and has one table, `students`.

## Running the application

1. Copy the `php-crud` folder into your XAMPP `htdocs` folder (for example `C:\xampp\htdocs\php-crud`).
2. If your MySQL `root` account has a password, update `$password` in `db.php`.
3. Open http://localhost/php-crud/ to use the application.

## Features

- **Create**: add a student with required-field, email, course and year validation. Duplicate student numbers and emails are rejected.
- **Read**: list all students (newest first) with a record count.
- **Search**: search by student number, first name, last name or course, then click Reset to show all records again.
- **Update**: edit a student in a pre-filled form.
- **Delete**: delete a student after a confirmation prompt (POST only).
- **Security**: PDO prepared statements on every query, server-side validation, and output escaped with `htmlspecialchars` to prevent XSS.

## Screenshots

| Operation | File |
|---|---|
| Dashboard | `screenshots/dashboard.png` |
| Create | `screenshots/create.png` |
| Read and search | `screenshots/read.png` |
| Update | `screenshots/update.png` |
| Delete | `screenshots/delete.png` |
