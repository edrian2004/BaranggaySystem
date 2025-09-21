<?php
session_start();
include_once("db_connect.php");

// Check if the user is logged in
if (!isset($_SESSION['resident_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$resident_id = $_SESSION['resident_id'];

try {
    $db_connect = new db_connect();
    $conn = $db_connect->connect();

    // Fetch user data
    $sql = "SELECT fname, lname, address, contact_number FROM resident WHERE resident_id = :resident_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':resident_id' => $resident_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<h4 style='color:red;'>User not found!</h4>";
        exit();
    }

    // Fetch complaint history
    $sql = "SELECT c.complaint_id, c.complaint_type, c.details, h.new_status, h.change_date 
            FROM complaint_history h 
            JOIN complaint c ON h.complaint_id = c.complaint_id 
            WHERE c.resident_id = :resident_id 
            ORDER BY h.change_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':resident_id' => $resident_id]);
    $complaint_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .navbar-brand { font-size: 1.2rem; }
        .btn-back, .btn-logout {
            font-size: 1.2rem;
            background: none;
            border: none;
            color: white;
        }
        .btn-logout {
            margin-left: auto;
        }
        .container { max-width: 700px; margin-top: 80px; }
        .profile-info, .complaint-history {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-label { font-weight: bold; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="navbar-brand mx-auto">User Profile</span>
        <div class="dropdown ms-auto">
            <button class="btn settings-btn dropdown-toggle" type="button" id="settingsMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                More
            </button>
            <ul class="dropdown-menu" aria-labelledby="settingsMenuButton">
            <li><a class="dropdown-item" href="main.php">Home</a></li>
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="aboutUs.php">About</a></li>
                <li><a class="dropdown-item" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Section -->
<div class="container">
    <div class="profile-info">
        <h3 class="text-center">Welcome, <?php echo htmlspecialchars($user['fname'] . ' ' . $user['lname']); ?>!</h3>

        <hr>
        <p><span class="profile-label">Address:</span> <?php echo htmlspecialchars($user['address']); ?></p>
        <p><span class="profile-label">Contact Number:</span> <?php echo htmlspecialchars($user['contact_number']); ?></p>
    </div>
</div>

<!-- Complaint History -->
<div class="container mt-4">
    <div class="complaint-history">
        <h4 class="text-center">Complaint History</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Details</th>
                    <th>Status</th>
                    <th>Updated On</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($complaint_history)): ?>
                    <?php foreach ($complaint_history as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['complaint_type']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['details']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['new_status']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['change_date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No complaints found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<style>
    
    .settings-btn {
            font-size: 1rem;
            background-color: white; 
            color: black;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }

        .settings-btn:hover {
            background-color: green; 
            color: white;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {  /* For smaller screens */
            .settings-btn {
                font-size: 0.9rem;
                padding: 6px 12px;
            }
        }

</style>

</body>
</html>