<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_var($_POST["student_id"] ?? "", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php?error=notfound");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        header("Location: index.php?message=deleted");
    } else {
        header("Location: index.php?error=notfound");
    }
    exit;

} catch (PDOException $e) {
    header("Location: index.php?error=failed");
    exit;
}
