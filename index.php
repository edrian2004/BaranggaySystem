<?php
session_start();
include_once("db_connect.php");


$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["contact"]) && isset($_POST["password"])) {
        $contact = $_POST["contact"];
        $password = $_POST["password"];

        try {
            $db_connect = new db_connect();
            $conn = $db_connect->connect();

            $sql = "SELECT * FROM resident WHERE contact_number = :contact";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':contact' => $contact]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                if ($user['status'] === 'blocked') {
                    $error = "Your account has been blocked. Contact your barangay admin.";
                } elseif ($user['password'] === $password) {
                    $_SESSION['resident_id'] = $user['resident_id'];
                    header("Location: main.php");
                    exit();
                } else {
                    $error = "Incorrect Password!";
                }
            } else {
                $error = "Contact Number does not exist!";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    } else {
        $error = "Please enter both contact number and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Dian-ay Resident Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color:rgb(247, 248, 249);
        }
        .login-container {
            max-width: 400px;
            margin: 60px auto;
            background-color:rgb(193, 196, 199);
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .login-logo {
            width: 130px;
            margin-bottom: 20px;
        }
        .login-title {
            font-size: 28px;
            font-weight: bold;
            color: #0d2f81;
            margin-bottom: 20px;
        }
        .btn-login {
            width: 100%;
            background-color: #0d2f81;
            border: none;
            padding: 10px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color:rgb(12, 32, 72);
            color: white;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .text-center a {
            text-decoration: none;
            color: #0d2f81;
            font-weight: bold;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .form-label {
            text-align: left;
            display: block;
        }
    </style>
</head>

<body>

<div class="login-container">

    <img src="Logo.jpg" alt="Barangay Dian-ay Logo" class="login-logo">
    
    <div class="login-title">Resident Login</div>

    <?php if (!empty($error)) : ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="mb-3 text-start">
            <label class="form-label">Contact Number:</label>
            <input type="text" name="contact" class="form-control" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label">Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login">Login</button>
    </form>

    <div class="text-center mt-3">
        <span>Don't have an account?</span>
        <a href="register.php">Create Account</a>
    </div>

    <div class="text-center mt-2">
        <a href="admin_login.php">Admin Login</a>
    </div>
</div>

</body>
</html>
