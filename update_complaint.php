<?php
session_start();
include_once("db_connect.php");


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $complaint_id = $_POST['complaint_id'];
    $assigned_department = $_POST['assigned_department'];
    $status = $_POST['status'];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();


        $sql = "UPDATE complaint SET assigned_department = :assigned_department, status = :status WHERE complaint_id = :complaint_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':assigned_department', $assigned_department);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':complaint_id', $complaint_id);
        $stmt->execute();


        $admin_id = $_SESSION['admin_id'];

        $sql_insert_history = "INSERT INTO complaint_history (complaint_id, admin_id, new_status, assigned_department, change_date)
                               VALUES (:complaint_id, :admin_id, :new_status, :assigned_department, NOW())";
        $stmt_insert = $conn->prepare($sql_insert_history);
        $stmt_insert->bindParam(':complaint_id', $complaint_id);
        $stmt_insert->bindParam(':admin_id', $admin_id);
        $stmt_insert->bindParam(':new_status', $status);
        $stmt_insert->bindParam(':assigned_department', $assigned_department);
        $stmt_insert->execute();

        echo "success";

    } catch (PDOException $e) {
        echo "error: " . $e->getMessage();
    }
}
?>
