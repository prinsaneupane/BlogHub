<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password != $confirm_password) {
        die("Passwords do not match.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (full_name, email, password)
            VALUES ('$full_name', '$email', '$hashed_password')";

   if (mysqli_query($conn, $sql)) {
   header("Location: ../../login.html?registered=1");
    exit();
} else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>