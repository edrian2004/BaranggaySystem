<?php
session_start();
include_once("db_connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a_username = $_POST["a_username"];
    $a_password = $_POST["a_password"];

    try {
        $db_connect = new db_connect();
        $conn = $db_connect->connect();

        $sql = "SELECT * FROM admin WHERE a_username = :a_username";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':a_username' => $a_username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['a_password'] === $a_password) {
                $_SESSION['admin_id'] = $user['admin_id'];
                $_SESSION['a_full_name'] = $user['a_full_name'];
                header("Location: admin.php");
                exit();
            } else {
                $error = "Incorrect Password!";
            }
        } else {
            $error = "Username does not exist!";
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Barangay Complaint Reporting System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 400px;
            margin-top: 50px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .logo {
            width: 130px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
            margin-bottom: 20px;
        }
        .login-header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .btn-login {
            width: 100%;
            background-color: #003366;
            border: none;
            padding: 10px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #002244;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .text-center a {
            text-decoration: none;
            color: #003366;
            font-weight: bold;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <img src="Logo.jpg" alt="Barangay Logo" class="logo">
    <div class="title">Barangay Reporting System</div>
    <div class="login-header">Admin Login</div>

    <?php if (!empty($error)) : ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div class="mb-3">
            <label class="form-label">Username:</label>
            <input type="text" name="a_username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password:</label>
            <input type="password" name="a_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login">Login</button>
    </form>

    <div class="text-center mt-3">
        <a href="index.php">Back to Resident Login</a>
    </div>
</div>

</body>
</html>
