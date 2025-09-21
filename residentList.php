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

    $search = '';
    $status_filter = '';
    $whereClause = '';
    $params = [];

    // Check if filtering by status
    if (isset($_GET['status'])) {
        $status_filter = $_GET['status'];
        $whereClause .= " WHERE status = :status";
        $params[':status'] = $status_filter;
    }

    // Check if searching by name
    if (isset($_GET['search'])) {
        $search = $_GET['search'];
        if ($whereClause) {
            $whereClause .= " AND CONCAT(fname, ' ', lname) LIKE :search";
        } else {
            $whereClause .= " WHERE CONCAT(fname, ' ', lname) LIKE :search";
        }
        $params[':search'] = "%$search%";
    }

    $sql = "SELECT *, CONCAT(fname, ' ', lname) AS full_name FROM resident $whereClause ORDER BY resident_id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $residents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total counts
    $countActive = $conn->query("SELECT COUNT(*) FROM resident WHERE status = 'Active'")->fetchColumn();
    $countBlocked = $conn->query("SELECT COUNT(*) FROM resident WHERE status = 'Blocked'")->fetchColumn();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resident List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        td, th { white-space: normal !important; word-wrap: break-word; max-width: 200px; }
        .clickable-name { color:rgb(0, 0, 1); text-decoration: underline; cursor: pointer; }
        .clickable-name:hover { font-weight: bold; }
        .modal-header .btn-close { margin: -1rem -1rem -1rem auto; }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Resident List</h2>

    <div class="mb-3">
        <a href="residentList.php?status=Active" class="btn btn-success">Active (<?php echo $countActive; ?>)</a>
        <a href="residentList.php?status=Blocked" class="btn btn-danger">Blocked (<?php echo $countBlocked; ?>)</a>
        <a href="residentList.php" class="btn btn-secondary">Show All</a>
    </div>

    <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" style="max-width: 250px;" placeholder="Search name..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-danger">
            <tr>
                <th>Full Name</th>
                <th>Password</th>
                <th>Purok Address</th>
                <th>Age</th>
                <th>Contact Number</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($residents)): ?>
                <?php foreach ($residents as $resident): ?>
                    <tr id="row_<?php echo $resident['resident_id']; ?>">
                        <td>
                            <span class="clickable-name" data-id="<?php echo $resident['resident_id']; ?>" data-name="<?php echo htmlspecialchars($resident['full_name']); ?>">
                                <?php echo htmlspecialchars($resident['full_name']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($resident['password']); ?></td>
                        <td><?php echo htmlspecialchars($resident['address']); ?></td>
                        <td><?php echo htmlspecialchars($resident['age']); ?></td>
                        <td><?php echo htmlspecialchars($resident['contact_number']); ?></td>
                        <td><?php echo htmlspecialchars($resident['status']); ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm block-resident" data-id="<?php echo $resident['resident_id']; ?>">Block</button>
                            <button class="btn btn-success btn-sm activate-resident" data-id="<?php echo $resident['resident_id']; ?>">Activate</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No residents found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="complaintModalLabel">Resident Complaints</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="complaintModalBody"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){

  // Block Resident
  $(".block-resident").click(function(){
      var id = $(this).data("id");
      if (confirm("Are you sure you want to block this resident?")) {
          $.post("block_resident.php", { resident_id: id }, function(response) {
              if (response == "success") {
                  alert("Resident has been blocked.");
                  $("#row_" + id).fadeOut();
              } else {
                  alert("Block failed.");
              }
          });
      }
  });

  // Activate Resident
  $(".activate-resident").click(function(){
      var id = $(this).data("id");
      if (confirm("Are you sure you want to activate this resident?")) {
          $.post("activate_resident.php", { resident_id: id }, function(response) {
              if (response == "success") {
                  alert("Resident has been activated.");
                  $("#row_" + id).fadeOut();
              } else {
                  alert("Activation failed.");
              }
          });
      }
  });

  // View Complaints
  $(".clickable-name").click(function(){
      const resident_id = $(this).data("id");
      const full_name = $(this).data("name");
      $.ajax({
          url: "fetch_resident_complaints.php",
          method: "GET",
          data: { resident_id: resident_id },
          success: function(response){
              $("#complaintModalLabel").text("Complaints filed by: " + full_name);
              $("#complaintModalBody").html(response);
              const modal = new bootstrap.Modal(document.getElementById('complaintModal'));
              modal.show();
          }
      });
  });

});
</script>

</body>
</html>
