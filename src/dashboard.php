<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli("localhost", "root", "", "25rp18168_shareride_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $conn->real_escape_string($_SESSION['user_email']);
$fname = '';
$lname = '';

$sql = "SELECT user_firstname, user_lastname, user_email FROM tbl_users WHERE user_email = '$email' LIMIT 1";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $fname = $row['user_firstname'];
    $lname = $row['user_lastname'];
    $email = $row['user_email'];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .profile-info {
            background-color: #f0f0f0;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .profile-info p {
            margin: 10px 0;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f44336;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover {
            background-color: #da190b;
        }
    </style>
</head>
<body>
    <h2>Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($fname . ' ' . $lname); ?>!</p>

    <div class="profile-info">
        <h3>Your Profile</h3>
        <p><strong>First Name:</strong> <?php echo htmlspecialchars($fname); ?></p>
        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($lname); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    </div>

    <a href="logout.php">Logout</a>
    <a href="index.php">Back to Home</a>

</body>
</html>
