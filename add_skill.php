<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? 0;

if (isset($_POST['add'])) {
    $offer = $_POST['offer'];
    $want = $_POST['want'];

    $conn->query("INSERT INTO skills (user_id, skill_offer, skill_want)
                  VALUES ('$user_id','$offer','$want')");
    echo "<script>alert('Skill Added');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Skill</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;

    background: linear-gradient(120deg, #232526, #414345);

    display: flex;
    justify-content: center;
    align-items: center;
}

.wrapper {
    width: 360px;
    padding: 30px;
    border-radius: 15px;

    background: #ffffff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);

    position: relative;
}

.wrapper::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, #ff512f, #dd2476);
    border-radius: 15px 15px 0 0;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;

    border: none;
    border-radius: 8px;
    background: #f1f1f1;

    transition: 0.3s;
}

input:focus {
    background: #e0e0e0;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;

    border: none;
    border-radius: 25px;

    background: linear-gradient(90deg, #ff512f, #dd2476);
    color: white;

    font-weight: bold;
    cursor: pointer;

    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

a {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #333;
}

a:hover {
    color: #dd2476;
}
</style>

</head>
<body>

<div class="wrapper">
    <h2>Add Skill</h2>

    <form method="POST">
        <input type="text" name="offer" placeholder="Skill You Offer" required>
        <input type="text" name="want" placeholder="Skill You Want" required>

        <button name="add">Add</button>
    </form>

    <a href="dashboard.php">← Back</a>
</div>

</body>
</html>