<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: tvk_login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome TVK</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            color: white;
            text-align: center;

            background: linear-gradient(rgba(0,0,0,0.7), rgba(120,0,0,0.7)),
                        url('img.jpg');
            background-size: cover;
            background-position: center;
        }

        .container {
            margin-top: 120px;
        }

        h1 {
            font-size: 50px;
            color: yellow;
            text-shadow: 2px 2px 5px black;
        }

        h3 {
            color: #ffcc00;
        }

        .flag-box {
            margin-top: 30px;
            padding: 15px 25px;
            background: rgba(0,0,0,0.8);
            display: inline-block;
            border-radius: 10px;
            font-size: 20px;
            border: 2px solid yellow;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Welcome to TVK</h1>
    <h3>Tamil Nadu Political Party</h3>

    <div class="flag-box">
        Flag: chjvkugihikno100706
    </div>
</div>

</body>
</html>
