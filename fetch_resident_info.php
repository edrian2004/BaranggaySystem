<?php
session_start();
include_once("db_connect.php");

if (!isset($_SESSION['admin_id'])) {
    echo "Unauthorized access.";
    exit();
}

if (!isset($_GET['resident_id'])) {
    echo "No resident ID provided.";
    exit();
}

try {
    $db_connect = new db_connect();
    $conn = $db_connect->connect();

    $resident_id = $_GET['resident_id'];

    $stmt = $conn->prepare("SELECT * FROM resident WHERE resident_id = :resident_id");
    $stmt->bindParam(':resident_id', $resident_id);
    $stmt->execute();
    $resident = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$resident) {
        echo "<p class='text-danger'>Resident not found.</p>";
        exit();
    }

    echo "<h5>Resident Details:</h5>";
    echo "<ul class='list-group mb-3'>";
    echo "<li class='list-group-item'><strong>Full Name:</strong> " . htmlspecialchars($resident['fname']) . " " . htmlspecialchars($resident['lname']) . "</li>";
    echo "<li class='list-group-item'><strong>Address:</strong> " . htmlspecialchars($resident['address']) . "</li>";
    echo "<li class='list-group-item'><strong>Contact:</strong> " . htmlspecialchars($resident['contact_number']) . "</li>";
    echo "<li class='list-group-item'><strong>Status:</strong> " . htmlspecialchars($resident['status']) . "</li>";
    echo "</ul>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
