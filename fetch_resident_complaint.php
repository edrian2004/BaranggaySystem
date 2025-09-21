<?php
include_once("db_connect.php");

if (isset($_GET['resident_id'])) {
    $resident_id = $_GET['resident_id'];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        $sql = "SELECT complaint_type, location, details, date_filed, status, image 
                FROM complaint 
                WHERE resident_id = :resident_id 
                ORDER BY date_filed DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':resident_id', $resident_id);
        $stmt->execute();
        $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($complaints) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-bordered table-striped">';
            echo '<thead class="table-light">
                    <tr>
                        <th>Complaint Type</th>
                        <th>Location</th>
                        <th>Details</th>
                        <th>Date Filed</th>
                        <th>Status</th>
                        <th>Image</th>
                    </tr>
                  </thead><tbody>';
            foreach ($complaints as $c) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($c['complaint_type']) . '</td>';
                echo '<td>' . htmlspecialchars($c['location']) . '</td>';
                echo '<td>' . nl2br(htmlspecialchars($c['details'])) . '</td>';
                echo '<td>' . htmlspecialchars($c['date_filed']) . '</td>';
                echo '<td>' . htmlspecialchars($c['status']) . '</td>';
                
                if (!empty($c['image'])) {
                    echo '<td><img src="uploads/' . htmlspecialchars($c['image']) . '" 
                                alt="Complaint Image" 
                                class="img-thumbnail zoomable" 
                                style="width: 80px; cursor: pointer;" 
                                onclick="enlargeImage(this)"></td>';
                } else {
                    echo '<td class="text-muted">No Image</td>';
                }

                echo '</tr>';
            }
            echo '</tbody></table></div>';
        } else {
            echo '<p class="text-center text-muted">No complaints filed.</p>';
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!-- Modal to display enlarged image -->
<div id="imageModal" class="modal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Complaint Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Enlarged Complaint Image" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to handle image enlargement -->
<script>
    function enlargeImage(imgElement) {
        var modal = new bootstrap.Modal(document.getElementById('imageModal'));
        var modalImage = document.getElementById('modalImage');
        modalImage.src = imgElement.src;  // Set the modal image source to the clicked image source
        modal.show();  // Show the modal
    }
</script>
