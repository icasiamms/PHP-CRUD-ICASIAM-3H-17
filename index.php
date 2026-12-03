<?php
require_once "read.php";

$page_title = "Student Management System";
require "includes/header.php";

$messages = [
    "added" => "Student successfully added.",
    "updated" => "Student successfully updated.",
    "deleted" => "Student successfully deleted."
];

$errors = [
    "invalid" => "Invalid input. Please check the submitted information.",
    "duplicate" => "Student number or email already exists.",
    "notfound" => "Student record not found.",
    "failed" => "The operation could not be completed."
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Student Management System</h2>
    <a href="create.php" class="btn btn-primary">+ Add Student</a>
</div>

<?php if (isset($_GET["message"])): ?>
    <div class="alert alert-success alert-dismissible fade show auto-hide">
        <?= e($messages[$_GET["message"]] ?? "Operation completed.") ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET["error"])): ?>
    <div class="alert alert-danger">
        <?= e($errors[$_GET["error"]] ?? "Something went wrong.") ?>
    </div>
<?php endif; ?>

<div class="card shadow">
    <div class="card-body">

        <form action="search.php" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                       placeholder="Search by student number, name or course..."
                       value="<?= e($search) ?>">
                <button class="btn btn-dark" type="submit">Search</button>
                <a href="index.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student Number</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= e($student["student_id"]) ?></td>
                            <td><?= e($student["student_number"]) ?></td>
                            <td><?= e($student["first_name"]) ?> <?= e($student["last_name"]) ?></td>
                            <td><?= e($student["email"]) ?></td>
                            <td><?= e($student["course"]) ?></td>
                            <td><?= e($student["year_level"]) ?></td>
                            <td class="text-nowrap">
                                <a href="edit.php?id=<?= e($student["student_id"]) ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="delete.php" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="student_id"
                                           value="<?= e($student["student_id"]) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No student records found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="text-muted mb-0">Total records: <?= count($students) ?></p>
    </div>
</div>

<?php require "includes/footer.php"; ?>
