<?php
session_start();
include_once("db_connect.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["resident_id"]) && !empty($_POST["resident_id"])) {
    $resident_id = $_POST["resident_id"];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        $sql = "DELETE FROM resident WHERE resident_id = :resident_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':resident_id' => $resident_id]);

        if ($stmt->rowCount() > 0) {
            echo "success";
        } else {
            echo "error";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); // Detailed error message for debugging
    }
} else {
    echo "Invalid request or missing resident_id.";
}
?>
