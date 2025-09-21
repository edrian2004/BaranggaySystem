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

    $sql = "SELECT c.*, CONCAT(r.fname, ' ', r.lname) AS full_name, image 
            FROM complaint c
            JOIN resident r ON c.resident_id = r.resident_id
            WHERE 1 ";

    if (!empty($_GET['filter_status'])) {
        $sql .= " AND c.status = :status ";
    }
    if (!empty($_GET['filter_type'])) {
        $sql .= " AND c.complaint_type = :type ";
    }
    if (!empty($_GET['filter_date'])) {
        $sql .= " AND DATE(c.date_filed) = :date ";
    }

    $sql .= " ORDER BY c.date_filed DESC";

    $stmt = $conn->prepare($sql);

    if (!empty($_GET['filter_status'])) {
        $stmt->bindParam(':status', $_GET['filter_status']);
    }
    if (!empty($_GET['filter_type'])) {
        $stmt->bindParam(':type', $_GET['filter_type']);
    }
    if (!empty($_GET['filter_date'])) {
        $stmt->bindParam(':date', $_GET['filter_date']);
    }

    $stmt->execute();
    $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalComplaints = count($complaints);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        td, th { white-space: normal !important; word-wrap: break-word; max-width: 200px; }
        .modal-img { max-height: 90vh; object-fit: contain; }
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
                <a href="complaintList.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="container mt-4">
    <h2 class="text-center">Complaint List</h2>

    <div class="text-end mb-3">
        <h5>Total Complaints: <?= $totalComplaints ?></h5>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-danger">
        <tr>
            <th>Resident Name</th>
            <th>Complaint Type</th>
            <th>Location</th>
            <th>Details</th>
            <th>Image</th>
            <th>Date Filed</th>
            <th>Assigned Department</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($complaints as $complaint): ?>
            <tr id="complaint_<?php echo $complaint['complaint_id']; ?>">
                <td>
                    <a href="#" class="view-complaints text-decoration-none"
                       data-resident-id="<?= $complaint['resident_id'] ?>"
                       data-resident-name="<?= htmlspecialchars($complaint['full_name']) ?>">
                        <?= htmlspecialchars($complaint['full_name']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($complaint['complaint_type']); ?></td>
                <td><?= htmlspecialchars($complaint['location']); ?></td>
                <td><?= nl2br(htmlspecialchars($complaint['details'])); ?></td>
                <td>
                    <?php $image = (!empty($complaint["image"]) ? $complaint["image"] : "default.avif"); ?>
                    <img src="uploads/<?= $image; ?>" class="img-thumbnail zoomable" style="width: 100px; cursor:pointer;">
                </td>
                <td><?= htmlspecialchars($complaint['date_filed']); ?></td>
                <td>
                    <select class="form-select department-select" data-id="<?= $complaint['complaint_id']; ?>">
                        <option value="">Select Department</option>
                        <option value="Police" <?= $complaint['assigned_department'] == "Police" ? "selected" : ""; ?>>Police</option>
                        <option value="Fire Department" <?= $complaint['assigned_department'] == "Fire Department" ? "selected" : ""; ?>>Fire Department</option>
                        <option value="Barangay Tanod" <?= $complaint['assigned_department'] == "Barangay Tanod" ? "selected" : ""; ?>>Barangay Tanod</option>
                        <option value="Garbage Collector" <?= $complaint['assigned_department'] == "Garbage Collector" ? "selected" : ""; ?>>Garbage Collector</option>
                        <option value="DPWH" <?= $complaint['assigned_department'] == "DPWH" ? "selected" : ""; ?>>DPWH</option>
                    </select>
                </td>
                <td>
                    <select class="form-select status-select" data-id="<?= $complaint['complaint_id']; ?>">
                        <option value="Pending" <?= $complaint['status'] == "Pending" ? "selected" : ""; ?>>Pending</option>
                        <option value="In Progress" <?= $complaint['status'] == "In Progress" ? "selected" : ""; ?>>In Progress</option>
                        <option value="Accomplished" <?= $complaint['status'] == "Accomplished" ? "selected" : ""; ?>>Accomplished</option>
                        <option value="Invalid" <?= $complaint['status'] == "Invalid" ? "selected" : ""; ?>>Invalid</option>
                    </select>
                </td>
                <td>
                    <button class="btn btn-success btn-sm update-complaint" data-id="<?= $complaint['complaint_id']; ?>">Submit</button><br><br>
                    <button class="btn btn-danger btn-sm delete-complaint" data-id="<?= $complaint['complaint_id']; ?>">Delete</button>
                </td>
            </tr>
        <?php endforeach; ?>
<div class="modal fade" id="residentComplaintsModal" tabindex="-1" aria-labelledby="residentComplaintsTitle" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="residentComplaintsTitle">Resident Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="residentComplaintsContent">
      </div>
    </div>
  </div>
</div>

        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){

    // delegated zoomable click handler (so it works even for dynamically loaded images)
    $(document).on("click", ".zoomable", function() {
        let src = $(this).attr("src");
        let modal = $('<div class="modal" style="display:block; background:rgba(0,0,0,0.8); position:fixed; top:0; left:0; width:100%; height:100%; z-index:9999;"></div>');
        let image = $('<img>').attr("src", src).css({
            display: "block",
            margin: "5% auto",
            "max-width": "90%",
            "max-height": "90%"
        });
        modal.append(image);
        modal.click(function(){ $(this).remove(); });
        $("body").append(modal);
    });

    $(".delete-complaint").click(function(){
        let id = $(this).data("id");
        if (confirm("Are you sure you want to delete this complaint?")) {
            $.post("delete_complaint.php", { complaint_id: id }, function(response){
                if(response === "success") {
                    $("#complaint_" + id).fadeOut();
                } else {
                    alert("Delete failed: " + response);
                }
            });
        }
    });

    $(".update-complaint").click(function(){
        let id = $(this).data("id");
        let department = $("#complaint_" + id + " .department-select").val();
        let status = $("#complaint_" + id + " .status-select").val();
        $.post("update_complaint.php", { complaint_id: id, assigned_department: department, status: status }, function(response){
            if(response === "success"){
                alert("Complaint updated.");
                window.location.reload();
            } else {
                alert("Update failed: " + response);
            }
        });
    });

    $(document).on("click", ".view-complaints", function(e){
        e.preventDefault();
        let residentId = $(this).data("resident-id");
        let residentName = $(this).data("resident-name");

        $("#residentComplaintsTitle").text(residentName + "'s Details");
        $("#residentComplaintsContent").html('<p class="text-center text-muted">Loading complaints...</p>');
        $("#residentComplaintsModal").modal("show");

              $.get("fetch_resident_info.php", { resident_id: residentId }, function(data){
            $("#residentComplaintsContent").html(data);
        });

    });
});

</script>
</body>
</html>
