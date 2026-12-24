<?php

$host = "Enter_Your_Host_Here"; // Replace with your actual host
$dbname = "student_db";
$username = "admin";
$password = "Enter_Your_Password_Here"; // Replace with your actual password

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    http_response_code(500);
    exit("Database connection failed.");

}
?>
