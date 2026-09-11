<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "../config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $title = trim($_POST["title"]);
    $category_id = $_POST["category_id"];
    $content = trim($_POST["content"]);
    $action = $_POST["action"];

    if ($action === "publish") {
        $status = "published";
    } else {
        $status = "draft";
    }

    $sql = "INSERT INTO story
            (user_id, category_id, title, content, status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iisss",
        $user_id,
        $category_id,
        $title,
        $content,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../../creator-dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    if ($action === "publish") {
    $status = "published";
} else {
    $status = "draft";
}
}


?>
