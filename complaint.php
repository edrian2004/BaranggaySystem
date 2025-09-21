<?php
session_start();
include_once("db_connect.php");
include("header_main.php");

if (!isset($_SESSION['resident_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resident_id = $_SESSION['resident_id'];
    $complaint_type = $_POST['complaint_type'];
    $details = $_POST['details'];
    $location = $_POST['location'];
    $date_filed = date('Y-m-d H:i:s');
    $image_name = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($image_ext, $allowed)) {
            $image_name = uniqid('complaint_', true) . '.' . $image_ext;
            $upload_dir = 'uploads/';

            //uploads directory
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true); 
            }

            if (move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
                echo "Image uploaded successfully: " . $upload_dir . $image_name . "<br>";
            } else {
                echo " Failed to move uploaded image.<br>";
            }
        } else {
            echo " Invalid image format. Allowed: jpg, jpeg, png, gif, webp.<br>";
        }
    }

    //inserting into the database
    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        $sql = "INSERT INTO complaint (resident_id, complaint_type, details, location, date_filed, image) 
        VALUES (:resident_id, :complaint_type, :details, :location, :date_filed, :image)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':resident_id' => $resident_id,
            ':complaint_type' => $complaint_type,
            ':details' => $details,
            ':location' => $location,
            ':date_filed' => $date_filed,
            ':image' => $image_name
        ]);
        
        echo "<script>alert('Complaint submitted successfully!'); window.location.href = 'main.php';</script>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File a Complaint</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-5"><br>
    <h2 class="text-center">File a Complaint</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="complaint_type" class="form-label">Complaint Type:</label>
            <select name="complaint_type" id="complaint_type" class="form-select" required>
                <option value="Noise">Noise</option>
                <option value="Garbage">Garbage</option>
                <option value="Road Issue">Road Issue</option>
                <option value="Illegal Activity">Illegal Activity</option>
                <option value="Fire Hazard">Fire Hazard</option>
                <option value="Flood">Flood</option>
                <option value="Violent Incidents">Violent Incidents</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="mb-3">
          <label for="location" class="form-label">Location (Purok):</label>
              <select name="location" id="location" class="form-select" required>
              <option value="" disabled selected>Select Purok</option>
              <option value="Purok 1">Purok 1</option>
              <option value="Purok 2">Purok 2</option>
              <option value="Purok 3">Purok 3</option>
              <option value="Purok 4">Purok 4</option>
              <option value="Purok 5">Purok 5</option>
             </select>
        </div>

        <div class="mb-3">
            <label for="details" class="form-label">Details:</label>
            <textarea name="details" id="details" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Upload Photo (Proof):</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit Complaint</button>
    </form>

</div>
</body>
</html>
