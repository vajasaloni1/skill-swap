<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? 0;

$query = "
SELECT u.name, s.skill_offer, s.skill_want
FROM skills s
JOIN users u ON s.user_id = u.id
WHERE s.skill_offer IN (
    SELECT skill_want FROM skills WHERE user_id = $user_id
)
AND s.skill_want IN (
    SELECT skill_offer FROM skills WHERE user_id = $user_id
)
AND s.user_id != $user_id
";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Matches</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .user-card {
            background: rgba(255,255,255,0.15);
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .user-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.25);
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
        }

        .user-info {
            font-size: 14px;
            opacity: 0.8;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(45deg, #ff512f, #dd2476);
            padding: 10px 20px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .back-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .no-data {
            text-align: center;
            opacity: 0.7;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Matching Users</h2>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="user-card">
                <div class="user-name">'.$row['name'].'</div>
                <div class="user-info">Skill: '.$row['skill'].'</div>
            </div>
            ';
        }
    } else {
        echo '<p class="no-data">No matching users found 😕</p>';
    }
    ?>

    <a href="dashboard.php" class="back-btn">⬅ Back</a>
</div>

</body>
</html>