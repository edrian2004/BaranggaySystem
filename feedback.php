<?php
session_start();
include_once("db_connect.php");
include("header.php");

try {
    $db_connect = new db_connect();
    $conn = $db_connect->connect();

    $sql = "SELECT f.feedback_id, r.fname, r.lname, f.comments, f.date_submitted
            FROM feedback f
            JOIN resident r ON f.resident_id = r.resident_id
            ORDER BY f.date_submitted DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (isset($_GET['delete_feedback_id'])) {
        $feedback_id = $_GET['delete_feedback_id'];
        
        $delete_sql = "DELETE FROM feedback WHERE feedback_id = :feedback_id";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bindParam(':feedback_id', $feedback_id);
        $delete_stmt->execute();
        
        header("Location: feedback.php");
        exit;
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Barangay Reporting System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .feedback-table th, .feedback-table td {
            text-align: center;
            vertical-align: middle;
        }

        .feedback-table {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Feedback List</h2>

    <?php if ($feedbacks): ?>
        <div class="table-responsive">
            <table class="table table-bordered feedback-table">
                <thead class="table-light">
                    <tr>
                        <th>Resident Name</th>
                        <th>Comments</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedbacks as $feedback): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($feedback['fname'] . ' ' . $feedback['lname']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($feedback['comments'])); ?></td>
                            <td><?php echo htmlspecialchars($feedback['date_submitted']); ?></td>
                            <td>
                                <a href="feedback.php?delete_feedback_id=<?php echo $feedback['feedback_id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-center">No feedback available.</p>
    <?php endif; ?>
</div>

</body>
</html>
