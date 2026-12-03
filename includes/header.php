<?php
$page_title = $page_title ?? "Student Management System";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">SIMS</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Students</a>
            <a class="nav-link" href="create.php">Add Student</a>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
