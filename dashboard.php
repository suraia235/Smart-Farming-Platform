<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Farming Dashboard</title>
</head>
<body>

<h1>Welcome to Smart Farming Platform</h1>
<p>Login Successful!</p>

</body>
</html>
