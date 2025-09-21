
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="#">
            <img src="Logo.jpg" alt="Barangay Logo"> 
            Barangay Reporting System
        </a>
        <div class="dropdown ms-auto">
            <button class="btn settings-btn dropdown-toggle" type="button" id="settingsMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                More
            </button>
            <ul class="dropdown-menu" aria-labelledby="settingsMenuButton">
                <li><a class="dropdown-item" href="main.php">Home</a></li>
                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="aboutUs.php">About</a></li>
                <li><a class="dropdown-item" href="index.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar-brand img {
        width: 40px;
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

    @media (max-width: 576px) {
        .settings-btn {
            font-size: 0.9rem;
            padding: 6px 12px;
        }

        .navbar-brand {
            font-size: 1.2rem;
        }
    }
</style>
