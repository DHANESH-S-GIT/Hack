<?php
ob_start(); // Start output buffering

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$registered = 0;
$userexists = 0;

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
    $fname = trim($_POST['fname']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT); // Hashing the password
    $phonenumber = trim($_POST['phonenumber']);
    $address = trim($_POST['address']);
    $ad_image_url = trim($_POST['ad_image_url']);

    // Debugging: Output received data (Comment or remove in production)
    // var_dump($fname, $email, $phonenumber, $address, $ad_image_url);

    // Check if user already exists
    $sql = "SELECT * FROM vendors WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);

    if (!$stmt->execute()) {
        die("Error checking user: " . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $userexists = 1; // User already exists
    } else {
        // Insert new user
        $insert_sql = "INSERT INTO vendors (fname, password, email, phonenumber, address, ad_image_url) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($insert_sql);

        if (!$stmt) {
            die("Error preparing statement: " . $con->error);
        }

        $stmt->bind_param("ssssss", $fname, $password, $email, $phonenumber, $address, $ad_image_url);

        if ($stmt->execute()) {
            $registered = 1; // Signup successful
            header("Location: login2.php"); // Redirect to login
            exit();
        } else {
            die("Error inserting data: " . $stmt->error);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Vendor Signup</title>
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
    <h2>Restaurant Vendor Signup</h2>

    <?php if ($registered): ?>
        <div class="message">Signup successful! Redirecting to login...</div>
    <?php elseif ($userexists): ?>
        <div class="error">User already exists with this email.</div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="fname">Restaurant Name / Username:</label>
        <input type="text" id="fname" name="fname" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required>

        <label for="phonenumber">Contact Number:</label>
        <input type="text" id="phonenumber" name="phonenumber" required>

        <label for="address">Location:</label>
        <input type="text" id="address" name="address" required>

        <label for="ad_image_url">Ad Image URL:</label>
        <input type="text" id="ad_image_url" name="ad_image_url" placeholder="https://example.com/ad.jpg" required>

        <button type="submit">Signup</button>
    </form>
</div>
</body>
</html>