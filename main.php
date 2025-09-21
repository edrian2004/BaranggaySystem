<?php
session_start();
include_once("db_connect.php");
include_once("header_main.php"); 

if (!isset($_SESSION['resident_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Reporting System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Card hover effects */
        .dashboard-card {
            min-height: 150px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            width: 40px; /* Adjust the size of the logo */
            height: 40px;
            margin-right: 10px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .navbar-nav .nav-link {
            color: white !important;
        }

        .navbar-nav .nav-link:hover {
            color: #ffcc00 !important;
        }

        /* Footer style */
        footer {
            background-color: rgba(248, 249, 250, 0.9);
            padding: 15px 0;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        footer p {
            margin: 0;
            font-size: 14px;
            color: rgb(14, 17, 19);
        }

        .container {
            margin-top: 80px; /* Adjust to prevent overlap with fixed navbar */
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .settings-btn {
                font-size: 0.9rem;
                padding: 6px 12px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }
        }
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
</head>
<body>

<!-- Main Content -->
<div class="container">
    <div class="row">
        <!-- Report a Complaint Button -->
        <div class="col-12 text-center my-4">
            <a href="complaint.php" class="btn btn-danger btn-lg">Report a Complaint</a>
        </div>
    </div>

    <!-- Dashboard Panels -->
    <div class="row g-4">
        <!-- Barangay Announcements -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow p-3">
                <h5 class="card-title">Barangay Announcements</h5>
                <ul class="list-group">
                    <li class="list-group-item">Community cleanup on Saturday</li>
                    <li class="list-group-item">COVID-19 vaccination schedule available</li>
                    <li class="list-group-item">Barangay assembly next month</li>
                </ul>
            </div>
        </div>

        <!-- Emergency Contacts -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow p-3">
                <h5 class="card-title">Emergency Contacts</h5>
                <ul class="list-group">
                    <li class="list-group-item">Police: 911</li>
                    <li class="list-group-item">Fire Department: 922</li>
                    <li class="list-group-item">Barangay Office: (02) 123-4567</li>
                </ul>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="col-md-6 col-lg-4">
            <div class="card dashboard-card shadow p-3">
                <h5 class="card-title">Upcoming Events</h5>
                <ul class="list-group">
                    <li class="list-group-item">Blood Donation Drive - May 15</li>
                    <li class="list-group-item">Community Clean-Up - May 20</li>
                    <li class="list-group-item">Barangay Assembly - May 25</li>
                </ul>
            </div>
        </div>
    </div>

 

</div>

<!-- Footer -->
<footer>
    <p>&copy; <?php echo date("Y"); ?> Barangay Reporting System. All rights reserved.</p>
</footer>

</body>
</html>
