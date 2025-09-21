<?php
session_start();
include_once("db_connect.php");

if (!isset($_SESSION['resident_id'])) {
    header("Location: login.php");
    exit();
}

try {
    $db_connect = new db_connect();
    $conn = $db_connect->connect();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $resident_id = $_SESSION['resident_id'];
        $comments = trim($_POST['comments']);

        if (!empty($comments)) {
            $sql = "INSERT INTO feedback (resident_id, comments) VALUES (:resident_id, :comments)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':resident_id', $resident_id);
            $stmt->bindParam(':comments', $comments);
            $stmt->execute();
            $success_message = "Thank you for your feedback!";
        } else {
            $error_message = "Please enter your feedback.";
        }
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Barangay Reporting System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .content-container {
            margin-top: 80px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            margin: auto;
        }

        .dropdown-toggle {
            font-size: 1rem;
            background-color: white;
            color: black;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }

        .dropdown-toggle:hover {
            background-color: green;
            color: white;
        }

        footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        footer p {
            margin: 0;
            font-size: 14px;
            color: #6c757d;
        }
    body {
        font-size: 1rem;
    }

    h2 {
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    h3 {
        font-size: 1.4rem;
        margin-top: 30px;
        margin-bottom: 15px;
    }

    .content-container {
        margin-top: 90px;
        margin-bottom: 80px;
    }

    .navbar-brand {
        font-size: 1.5rem;
    }

    .dropdown-toggle {
        font-size: 1rem;
        background-color: white;
        color: black;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        transition: background 0.3s ease-in-out;
    }

    .dropdown-toggle:hover {
        background-color: green;
        color: white;
    }

    textarea {
        font-size: 1rem;
    }

    button {
        font-size: 1rem;
    }

    footer {
        background-color: #f8f9fa;
        padding: 20px 0;
        text-align: center;
        position: fixed;
        width: 100%;
        bottom: 0;
        z-index: 999;
    }

    footer p {
        margin: 0;
        font-size: 0.85rem;
        color: #6c757d;
    }

    @media (max-width: 576px) {
        h2 {
            font-size: 1.5rem;
        }

        h3 {
            font-size: 1.2rem;
        }

        .navbar-brand {
            font-size: 1.3rem;
        }

        .dropdown-toggle {
            padding: 6px 12px;
        }

        footer p {
            font-size: 0.8rem;
        }
    }
</style>

</head>
<body>

<nav class="navbar navbar-dark bg-primary fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="navbar-brand mx-auto">Barangay Reporting System</span>

        
        <div class="dropdown ms-auto">
            <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                More
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="main.php">Home</a></li>
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="aboutUs.php">About</a></li>
                <li><a class="dropdown-item" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>


<div class="container content-container">
    <h2>About Us</h2>
    <p>
        Welcome to our Barangay Reporting System!  
        This platform allows residents to easily report complaints and concerns within the barangay, as well as view community announcements and emergency contact information.  
        We're committed to making our community better and more responsive to the needs of our people.
    </p>

    <hr>

    <h3>Send us your Feedback</h3>
    <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
    <?php if (isset($error_message)) echo "<div class='alert alert-danger'>$error_message</div>"; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="comments" class="form-label">Your Feedback</label>
            <textarea class="form-control" id="comments" name="comments" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Feedback</button>
    </form>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Barangay Reporting System. All rights reserved.</p>
</footer>

</body>
</html>
