<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "<div style='color:red;'>Username and Password required!</div>";
    } else {

        if ($username == "admin" && $password == "1234") {
            $_SESSION['user'] = $username;
            $message = "<div style='color:green;'>Login Successful!</div>";
        } else {
            $message = "<div style='color:red;'>Invalid Username or Password!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Smart Farming Platform</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: #f4f7fc;
}

.login-box{
    width: 350px;
    margin: 100px auto;
    padding: 30px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

input{
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    box-sizing: border-box;
}

button{
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover{
    background: #218838;
}

h2{
    text-align: center;
    color: #28a745;
}
</style>

</head>
<body>

<div class="login-box">
    <h2>Smart Farming Platform Login</h2>

    <?php echo $message; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username">
        <input type="password" name="password" placeholder="Enter Password">
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "<div style='color:red;'>Username and Password required!</div>";
    } else {

        if ($username == "admin" && $password == "1234") {

            $_SESSION['user'] = $username;

            // Dashboard page এ পাঠাবে
            header("Location: dashboard.php");
            exit();

        } else {
            $message = "<div style='color:red;'>Invalid Username or Password!</div>";
        }
    }
}
?>
