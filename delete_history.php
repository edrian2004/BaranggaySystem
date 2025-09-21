<?php
session_start();
include_once("db_connect.php");

if (!isset($_SESSION['admin_id'])) {
    echo "unauthorized";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["complaint_id"])) {
    $complaint_id = $_POST["complaint_id"];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();


        $deleteHistory = $conn->prepare("DELETE FROM complaint_history WHERE complaint_id = :complaint_id");
        $deleteHistory->execute([':complaint_id' => $complaint_id]);

        if ($deleteHistory->rowCount() > 0) {
            echo "success";  
        } else {
            echo "error";  
        }
    } catch (PDOException $e) {
        echo "error"; 
    }
} else {
    echo "invalid";  
}
?>
