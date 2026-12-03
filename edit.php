<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php?error=notfound");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header("Location: index.php?error=notfound");
    exit;
}

$page_title = "Edit Student";
require "includes/header.php";
?>

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Student Information</h4>
    </div>

    <div class="card-body">
        <form action="update.php" method="POST" class="needs-validation" novalidate>

            <input type="hidden" name="student_id" value="<?= e($student["student_id"]) ?>">

            <div class="mb-3">
                <label class="form-label" for="student_number">Student Number</label>
                <input type="text" id="student_number" name="student_number" class="form-control"
                       maxlength="30" value="<?= e($student["student_number"]) ?>" required>
                <div class="invalid-feedback">Student number is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" class="form-control"
                       maxlength="100" value="<?= e($student["first_name"]) ?>" required>
                <div class="invalid-feedback">First name is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" class="form-control"
                       maxlength="100" value="<?= e($student["last_name"]) ?>" required>
                <div class="invalid-feedback">Last name is required.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       maxlength="150" value="<?= e($student["email"]) ?>" required>
                <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="course">Course</label>
                <select id="course" name="course" class="form-select" required>
                    <?php foreach ($allowed_courses as $course): ?>
                        <option value="<?= e($course) ?>"
                            <?= $student["course"] === $course ? "selected" : "" ?>>
                            <?= e($course) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="year_level">Year Level</label>
                <select id="year_level" name="year_level" class="form-select" required>
                    <?php for ($year = 1; $year <= 4; $year++): ?>
                        <option value="<?= $year ?>"
                            <?= (int)$student["year_level"] === $year ? "selected" : "" ?>>
                            <?= $year ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">Update Student</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require "includes/footer.php"; ?>
