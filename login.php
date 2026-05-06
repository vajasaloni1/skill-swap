<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* Body */
body {
    margin: 0;
    padding: 0;
    background: #e0e5ec;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    background: #e0e5ec;
    padding: 40px;
    border-radius: 20px;
    width: 320px;
    text-align: center;
    box-shadow: 10px 10px 20px #b8bec6,
                -10px -10px 20px #ffffff;
}

.login-box h2 {
    color: #6c5ce7;
    margin-bottom: 25px;
}

.login-box input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border: none;
    border-radius: 10px;
    background: #e0e5ec;
    box-shadow: inset 5px 5px 10px #b8bec6,
                inset -5px -5px 10px #ffffff;
    outline: none;
    font-size: 14px;
    color: #000; /* 🔥 text fix */
}

.login-box input::placeholder {
    color: #666;
}

.login-box button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    border: none;
    border-radius: 10px;
    background: #4a90e2; /* 🔥 visible color */
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.login-box button:hover {
    background: #357abd;
}

.login-box button:active {
    transform: scale(0.97);
}

.login-box p {
    margin-top: 15px;
    font-size: 14px;
    color: #444;
}

.login-box p a {
    color: #4a90e2;
    text-decoration: none;
    font-weight: 500;
    position: relative;
    transition: 0.3s;
}

.login-box p a:hover {
    color: #000;
}

.login-box p a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 0%;
    height: 2px;
    background: #4a90e2;
    transition: 0.3s;
}

.login-box p a:hover::after {
    width: 100%;
}
</style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br><br>
        <button name="login">Login</button>
    </form>

    <p>No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>