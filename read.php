<?php
require_once "db.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $sql = "SELECT * FROM students
            WHERE student_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
            OR course LIKE ?
            ORDER BY student_id DESC";

    $stmt = $pdo->prepare($sql);
    $keyword = "%$search%";
    $stmt->execute([$keyword, $keyword, $keyword, $keyword]);

} else {
    $sql = "SELECT * FROM students ORDER BY student_id DESC";
    $stmt = $pdo->query($sql);
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
