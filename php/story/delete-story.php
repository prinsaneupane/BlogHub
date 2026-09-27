<?php

session_start();

require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.html");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: ../../creator-dashboard.php");
    exit();
}

$story_id = (int) $_GET["id"];
$user_id = $_SESSION["user_id"];

$sql = "DELETE FROM story
        WHERE story_id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $story_id,
    $user_id
);

mysqli_stmt_execute($stmt);

header("Location: ../../creator-dashboard.php?deleted=1");
exit();

?>