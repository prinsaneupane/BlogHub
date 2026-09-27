<?php

session_start();

require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $story_id = (int) $_POST["story_id"];

    $title = trim($_POST["title"]);
    $category_id = (int) $_POST["category_id"];
    $content = trim($_POST["content"]);

    $action = $_POST["action"];

    if ($action === "publish") {
        $status = "published";
    } else {
        $status = "draft";
    }

    $sql = "UPDATE story
            SET title = ?,
                category_id = ?,
                content = ?,
                status = ?
            WHERE story_id = ?
            AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sissii",
        $title,
        $category_id,
        $content,
        $status,
        $story_id,
        $user_id
    );

    mysqli_stmt_execute($stmt);

    header("Location: ../../creator-dashboard.php?updated=1");
    exit();
}
?>