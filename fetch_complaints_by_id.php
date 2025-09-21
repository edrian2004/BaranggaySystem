<?php
include_once("db_connect.php");

if (isset($_GET['complaint_id'])) {
    $complaintId = $_GET['complaint_id'];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        // Fetch complaint by ID 
        $sql = "SELECT 
                    c.complaint_id, 
                    CONCAT(r.fname, ' ', r.lname) AS full_name, 
                    c.complaint_type,
                    c.location, 
                    c.details, 
                    c.date_filed, 
                    c.image 
                FROM 
                    complaint c
                JOIN 
                    resident r ON c.resident_id = r.resident_id
                WHERE 
                    c.complaint_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$complaintId]);
        $complaint = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($complaint) {
            echo '<table class="table table-bordered">';
            echo '<tr><th>Resident Name</th><td>' . htmlspecialchars($complaint['full_name']) . '</td></tr>';
            echo '<tr><th>Complaint Type</th><td>' . htmlspecialchars($complaint['complaint_type']) . '</td></tr>';
            echo '<tr><th>Location</th><td>' . htmlspecialchars($complaint['location']) . '</td></tr>';
            echo '<tr><th>Details</th><td>' . nl2br(htmlspecialchars($complaint['details'])) . '</td></tr>';
            echo '<tr><th>Date Filed</th><td>' . htmlspecialchars($complaint['date_filed']) . '</td></tr>';
            
            if (!empty($complaint['image'])) {
                echo '<tr><th>Image</th>
                        <td>
                            <img src="uploads/' . htmlspecialchars($complaint['image']) . '" 
                                 class="img-thumbnail" style="max-width: 200px;">
                        </td>
                      </tr>';
            } else {
                echo '<tr><th>Image</th><td>No Image</td></tr>';
            }

            echo '</table>';
        } else {
            echo '<p class="text-center text-muted">No complaint found with that ID.</p>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>


