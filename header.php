<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #003366;">
  <div class="container">

    <a class="navbar-brand fw-bold text-white" href="admin.php">
        <img src="Logo.jpg" alt="Barangay Logo" width="30" height="30" class="d-inline-block align-top"> 
        Barangay Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-4">
        <li class="nav-item">
          <a class="nav-link nav-btn" href="residentList.php">Resident List</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-btn" href="complaintList.php">Complaint List</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-btn" href="admin.php">Complaint History</a>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle nav-btn" href="#" id="menuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Menu
          </a>
          <ul class="dropdown-menu" aria-labelledby="menuDropdown">
            <li><a class="dropdown-item" href="feedback.php">Feedback</a></li>
            <li><a class="dropdown-item logout-btn" href="index.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  .nav-btn-group {
    gap: 10px;
    display: flex;
  }

  .nav-btn {
    background-color: rgba(255, 255, 255, 0.2);
    color: white !important;
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease, color 0.3s ease;
    font-weight: 600;
  }

  .nav-btn:hover {
    background-color: white;
    color: #003366 !important;
  }

  .dropdown-menu {
    min-width: 200px;
  }

  .dropdown-item:hover {
    background-color: #f6f2f3;
  }

  .navbar-nav.ms-4 {
    margin-left: 10px;
  }

  .navbar-nav .nav-item .nav-link {
    font-weight: 600;
  }

  @media (max-width: 767px) {
    .navbar-nav {
      text-align: center;
      width: 100%;
    }
  }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
