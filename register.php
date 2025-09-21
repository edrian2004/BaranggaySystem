<?php
session_start();
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 400px;
            margin-top: 50px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-register {
            width: 100%;
        }
        .form-control {
            border-radius: 5px;
        }
        .text-center a {
            text-decoration: none;
            color: #007bff;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Registration</h2>

        <?php
    if (isset($_SESSION["message"])) {
    $alertType = isset($_SESSION["alert_type"]) ? $_SESSION["alert_type"] : "alert-info";
    echo "<div class='alert $alertType text-center' role='alert'>{$_SESSION["message"]}</div>";
    unset($_SESSION["message"]);
    unset($_SESSION["alert_type"]);
    }
    ?>


    <form method="post" action="model/resident.php">
        <div class="mb-3">
            <label for="fname" class="form-label">First Name:</label>
            <input type="text" name="fname" id="fname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="lname" class="form-label">Last Name:</label>
            <input type="text" name="lname" id="lname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="age">Age:</label>
            <input type="text" name="age" id="age" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Purok Address:</label>
            <input type="text" name="address" id="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact_number" class="form-label">Contact Number:</label>
            <input type="text" name="contact_number" id="contact_number" class="form-control"
                   pattern="[0-9]{11}"
                   title="Enter exactly 11 digits" required>
        </div>

        <input type="hidden" name="status" value="active">

        <button type="submit" name="submit" class="btn btn-primary btn-register">Register</button>
    </form>

    <div class="text-center mt-3">
        <span>Already have an account?</span>
        <a href="index.php">Login Account</a>
    </div>
</div>

</body>
</html>
