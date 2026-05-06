<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
        }

        .left {
            width: 50%;
            background: linear-gradient(135deg, #ff9a9e, #a18cd1);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
            flex-direction: column;
        }

        .left h1 {
            font-size: 40px;
            color: #222;
        }

        .left p {
            margin-top: 10px;
            font-size: 18px;
            color: #222;
        }

        .right {
            width: 50%;
            background: #1e1e2f;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-box {
            width: 320px;
        }

        .form-box h2 {
            color: #fff;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 6px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff7a18;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover {
            background: #ff4e00;
        }

       p {    
      color: #ccc;
      margin-top: 20px;
       }

      p a {
     color: #ff5a1f;
     text-decoration: none;
     position: relative;
     font-weight: 500;
     }

 p a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 0%;
    height: 2px;
    background: #000;   /* black line */
    transition: 0.3s;
}

 p a:hover::after {
    width: 100%;
}

        @media(max-width: 768px){
            .left {
                display: none;
            }
            .right {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="left">
        <h1>Welcome 👋</h1>
        <p>Join us & start your journey</p>
    </div>

    <div class="right">
        <div class="form-box">
            <h2>Register</h2>

            <input type="text" placeholder="Full Name">
            <input type="email" placeholder="Email Address">
            <input type="password" placeholder="Password">

            <button>Sign Up</button>

            <p>Already have account? <a href="login.php">Login</a></p>
        </div>
    </div>

</body>
</html>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')");
    echo "<script>alert('Registered Successfully');</script>";
}
?>