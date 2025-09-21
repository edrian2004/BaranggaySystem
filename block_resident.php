<?php
session_start();
include_once("db_connect.php");

if (!isset($_SESSION['admin_id'])) {
    echo "unauthorized";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["resident_id"])) {
    $resident_id = $_POST["resident_id"];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        $sql = "UPDATE resident SET status = 'blocked' WHERE resident_id = :resident_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':resident_id' => $resident_id]);

        if ($stmt->rowCount() > 0) {
            echo "success";
        } else {
            echo "error";
        }
    } catch (PDOException $e) {
        echo "error";
    }
}
?>
