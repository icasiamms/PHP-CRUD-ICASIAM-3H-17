<?php
require_once "db.php";
$page_title = "Add Student";
require "includes/header.php";
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Add New Student</h4>
    </div>

    <div class="card-body">
        <form action="add.php" method="POST" class="needs-validation" novalidate>

            <div class="mb-3">
                <label class="form-label" for="student_number">Student Number</label>
                <input type="text" id="student_number" name="student_number"
                       class="form-control" maxlength="30" required>
                <div class="invalid-feedback">Student number is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name"
                       class="form-control" maxlength="100" required>
                <div class="invalid-feedback">First name is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name"
                       class="form-control" maxlength="100" required>
                <div class="invalid-feedback">Last name is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="form-control" maxlength="150" required>
                <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="course">Course</label>
                <select id="course" name="course" class="form-select" required>
                    <option value="">Select Course</option>
                    <?php foreach ($allowed_courses as $course): ?>
                        <option value="<?= e($course) ?>"><?= e($course) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Select a course.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="year_level">Year Level</label>
                <select id="year_level" name="year_level" class="form-select" required>
                    <option value="">Select Year</option>
                    <option value="1">First Year</option>
                    <option value="2">Second Year</option>
                    <option value="3">Third Year</option>
                    <option value="4">Fourth Year</option>
                </select>
                <div class="invalid-feedback">Select a year level.</div>
            </div>

            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require "includes/footer.php"; ?>
