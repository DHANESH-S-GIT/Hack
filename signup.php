<?php
$registered = 0;
$userexists = 0;

$host = "localhost";
$username = "root";
$password = "";
$database = "hack_kec";

$con = new mysqli($host, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phonenumber = $_POST['phonenumber'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $num = mysqli_num_rows($result);
        if ($num > 0) {
            $userexists = 1;
        } else {
            $stmt = $con->prepare("INSERT INTO users (fname, email, password, phonenumber) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fname, $email, $password, $phonenumber);
            $stmt->execute();

            if ($stmt) {
                $registered = 1;
                header("Location: login.php");
                exit();
            } else {
                die(mysqli_error($con));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Foodzee</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: linear-gradient(to right, #004E92, #000428);
            color: white;
        }

        .signup-container {
            background: rgba(255, 255, 255, 0.12);
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            margin-bottom: 25px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
        }

        input::placeholder {
            color: #ddd;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #0078FF, #00C9FF);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease-in-out;
            margin-top: 12px;
            box-shadow: 0px 4px 12px rgba(0, 201, 255, 0.3);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0px 6px 15px rgba(0, 201, 255, 0.5);
        }

        p {
            margin-top: 15px;
        }

        a {
            color: #00C9FF;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Create Your Account</h2>

        <?php if ($registered): ?>
            <p style="color: lightgreen;">Successfully registered!</p>
        <?php elseif ($userexists): ?>
            <p style="color: red;">User already exists with this email.</p>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="text" name="fname" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="tel" name="phonenumber" placeholder="Mobile Number" required>
            <button type="submit">Create Account</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
        <p>advertisement ? <a href="signup2.php">signup</a></p>
    </div>
</body>
</html>
