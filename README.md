# Student Information Management System (PHP CRUD)

A web-based Student Information Management System (SIMS) built with PHP, MySQL, HTML, CSS and Bootstrap. It supports all four database operations: **Create**, **Read** (with search), **Update** and **Delete**.

## Group information

| | |
|---|---|
| Group number | 10 |
| Section | 3H |
| GitHub repository | https://github.com/icasiamms/PHP-CRUD-ICASIAM-3H-17 |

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
