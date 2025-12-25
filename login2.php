<?php
ob_start(); // Start output buffering

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$login_successful = 0;
$login_failed = 0;

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "hack_kec";

$con = new mysqli($host, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch form data
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check credentials
    $sql = "SELECT * FROM vendors WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Verify password
            if (password_verify($password, $user['password'])) {
                $login_successful = 1;
                header("Location: mainpage.php"); // Redirect to a dashboard or another page
                exit();
            } else {
                $login_failed = 1; // Incorrect password
            }
        } else {
            $login_failed = 1; // User not found
        }
    } else {
        die("Error checking user: " . $stmt->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Vendor Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            width: 100%;
            margin-top: 25px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: linear-gradient(to right, #0072ff, #00c6ff);
        }
        .message {
            text-align: center;
            color: green;
            margin-top: 15px;
        }
        .error {
            text-align: center;
            color: red;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Restaurant Vendor Login</h2>

    <?php if ($login_successful): ?>
        <div class="message">Login successful! Redirecting...</div>
    <?php elseif ($login_failed): ?>
        <div class="error">Invalid username or password. Please try again.</div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Sign In</button>
    </form>
</div>
</body>
</html>