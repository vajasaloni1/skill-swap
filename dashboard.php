<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #e6fff9; 
}

.container {
    width: 320px;
    margin: 100px auto;
}

h2 {
    color: #0f766e; 
    margin-bottom: 30px;
    font-weight: 600;
}

a {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #334155;
    font-size: 17px;
    margin: 18px 0;
    position: relative;
    transition: 0.3s;
}

.icon {
    margin-right: 12px;
    font-size: 18px;
}

a::after {
    content: "";
    position: absolute;
    left: 30px;
    bottom: -4px;
    width: 0%;
    height: 2px;
    background: #14b8a6;
    transition: 0.4s;
}

a:hover {
    color: #14b8a6;
    transform: translateX(5px);
}

a:hover::after {
    width: 70%;
}

.logout {
    color: #dc2626;
}

.logout::after {
    background: #dc2626;
}
</style>
</head>

<body>

<div class="container">
    <h2>Dashboard</h2>

    <a href="add_skill.php">
        <span class="icon">➕</span>
        Add Skill
    </a>

    <a href="match.php">
        <span class="icon">🔍</span>
        Find Matches
    </a>

    <a href="logout.php" class="logout">
        <span class="icon">⎋</span>
        Logout
    </a>
</div>

</body>
</html>