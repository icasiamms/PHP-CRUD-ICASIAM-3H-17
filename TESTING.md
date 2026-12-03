# Testing Documentation

**Application:** Student Information Management System (PHP CRUD)
**Prepared by:** Icasiam, Marc S. (Part 4: Delete and Integration)
**Environment:** PHP 8.3, MySQL/MariaDB, Apache (XAMPP), Chrome
**Starting data:** `database.sql` imported fresh (3 sample records)

## System test cases

| # | Test case | Steps | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| 1 | Add a new student | Open `create.php`, fill in all fields (2026-0004, Ana Lim, ana@example.com, BSIS, 4), click Save Student | Record is saved and "Student successfully added." appears | Redirected to `index.php?message=added`; the new row is in the `students` table | Pass |
| 2 | Display student records | Open `index.php` | All records appear, newest first | All 6 records shown; "Total records: 6" | Pass |
| 3 | Search by student number | Search `2026-0002` | Matching record appears | 1 result (Maria Santos) | Pass |
| 4 | Search by name | Search `Pedro` | Matching record appears | 1 result (Pedro Reyes). Searching `BSIT` (course) returned 3 results | Pass |
| 5 | Edit a student | Click Edit on ID 2, change the first name to Mariah, then the email, course and year, and click Update Student | Changes are saved | Form was pre-filled; after saving, the row shows Mariah / mariah@example.com / BSIS / 3, which matches the database | Pass |
| 6 | Delete a student | Click Delete on ID 3, then click OK | Selected record is removed | "Student successfully deleted."; ID 3 is no longer in the database | Pass |
| 7 | Submit empty fields | Click Save Student with every field empty | Validation prevents invalid submission | Browser validation blocked the form and showed red messages. A direct POST to `add.php` was also rejected (`?error=invalid`) | Pass |
| 8 | Duplicate student number | Add a student with number `2026-0001` | Duplicate record is rejected | "Student number or email already exists." No row was added | Pass |
| 9 | Invalid email | Add a student with email `notanemail` | Validation rejects the input | Rejected with "Invalid input..." No row was added | Pass |
| 10 | Cancel deletion | Click Delete, then click Cancel in the prompt | Record remains in the database | ID 3 still listed and still in the database | Pass |

## Extra checks

| Check | Result |
|---|---|
| Opening `delete.php` with GET (`?student_id=1`) | Ignored, redirects to `index.php`, nothing deleted |
| `edit.php?id=999` (record doesn't exist) | Redirects with "Student record not found." |
| Entering `<script>alert(1)</script>` as a name | Shown as plain text (escaped), and the script doesn't run |
| Navigation (navbar, Cancel buttons, redirects) | Every page links back to the listing correctly |

## Screenshots

See the `screenshots/` folder: `dashboard.png`, `create.png`, `read.png`, `update.png`, `delete.png`.
