<?php
session_start();
include_once("db_connect.php");
include("header.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

try {
    $db_connect = new db_connect();
    $conn = $db_connect->connect();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Filters
$typeFilter = $_GET['filter_type'] ?? null;
$statusFilter = $_GET['filter_status'] ?? null;
$dateFilter = $_GET['filter_date'] ?? null;

// Base query
$query = "SELECT 
    ch.complaint_id,
    c.complaint_type,
    c.assigned_department,
    CONCAT(r.fname, ' ', r.lname) AS resident_name,
    a.a_username AS admin_username,
    ch.new_status,
    ch.change_date
FROM 
    complaint_history ch
JOIN 
    complaint c ON ch.complaint_id = c.complaint_id
JOIN 
    resident r ON c.resident_id = r.resident_id
JOIN 
    admin a ON ch.admin_id = a.admin_id";

$conditions = [];
$params = [];

if ($typeFilter) {
    $conditions[] = "c.complaint_type = ?";
    $params[] = $typeFilter;
}
if ($statusFilter) {
    $conditions[] = "ch.new_status = ?";
    $params[] = $statusFilter;
}
if ($dateFilter) {
    $startDate = date('Y-m-d', strtotime($dateFilter));
    $endDate = date('Y-m-d', strtotime($startDate . ' +6 days'));
    $conditions[] = "DATE(ch.change_date) BETWEEN ? AND ?";
    $params[] = $startDate;
    $params[] = $endDate;
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY ch.change_date DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$complaint_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCount = count($complaint_history);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint History</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .status-box {
            padding: 4px 8px;
            border-radius: 4px;
            color: #fff;
            font-weight: bold;
        }
        .pending { background-color: #ffc107; }        
        .in-progress { background-color: #17a2b8; }      
        .accomplished { background-color: #28a745; }  
        .invalid { background-color: #dc3545; }         
    </style>
</head>
<body>
<br>
<div class="container my-4">
    <div class="d-flex justify-content-center">
        <form method="get" class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="filter_status" class="form-select">
                    <option value="">Filter by Status</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Accomplished">Accomplished</option>
                    <option value="Invalid">Invalid</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="filter_type" class="form-select">
                    <option value="">Filter by Type</option>
                    <option value="Noise">Noise Complaint</option>
                    <option value="Road Accident">Road Accident</option>
                    <option value="Fire Hazard">Fire Incident</option>
                    <option value="Garbage">Uncollected Garbage</option>
                    <option value="Illegal Activity">Illegal Activity</option>
                    <option value="Flood">Flood</option>
                    <option value="Violent Incidents">Violent Incidents</option>
                </select>
            </div>
            <div class="col-auto">
                <input type="date" name="filter_date" class="form-control">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="admin.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="container mt-4">
    <h2 class="text-center">Complaint History</h2>
    <h5>Total Complaints: <?= $totalCount ?></h5>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-warning">
            <tr>
                <th>View</th>
                <th>Complaint Type</th>
                <th>Assigned Department</th>
                <th>Resident Name</th>
                <th>Changed By (Admin)</th>
                <th>New Status</th>
                <th>Change Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($complaint_history): ?>
                <?php foreach ($complaint_history as $history) : ?>
                    <tr>
                        <td>
                            <button class="btn btn-outline-primary btn-sm view-complaint" 
                                data-id="<?php echo $history['complaint_id']; ?>">
                                View Complaint
                            </button>
                        </td>
                        <td><?php echo htmlspecialchars($history['complaint_type']); ?></td>
                        <td><?php echo htmlspecialchars($history['assigned_department']); ?></td>
                        <td><?php echo htmlspecialchars($history['resident_name']); ?></td>
                        <td><?php echo htmlspecialchars($history['admin_username']); ?></td>
                        <td>
                            <span class="status-box <?php echo strtolower(str_replace(' ', '-', $history['new_status'])); ?>">
                                <?php echo htmlspecialchars($history['new_status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($history['change_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">No complaints found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="complaintModalLabel">Complaint List</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="complaintModalBody"></div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
    $(".view-complaint").click(function(){
        const complaintId = $(this).data("id");

        $.ajax({
            url: "fetch_complaints_by_id.php",
            method: "GET",
            data: { complaint_id: complaintId },
            success: function(response){
                $("#complaintModalLabel").text("Complaint Details (ID: " + complaintId + ")");
                $("#complaintModalBody").html(response);
                const modal = new bootstrap.Modal(document.getElementById('complaintModal'));
                modal.show();
            }
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
