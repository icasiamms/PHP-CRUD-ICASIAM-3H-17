<?php
$search = trim($_GET["search"] ?? "");

if ($search === "") {
    header("Location: index.php");
} else {
    header("Location: index.php?search=" . urlencode($search));
}
exit;
