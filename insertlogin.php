<?php
session_start();
include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }

        .message {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .back-to-login {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #333;
            border: 1px solid #333;
            padding: 5px 15px;
            border-radius: 3px;
            transition: background-color 0.3s ease;
        }

        .back-to-login:hover {
            background-color: #333;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="message">
        <?php
        session_start();
        include 'config.php';

        // Check if POST request is sent
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            
            // Check and retrieve data from the form
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Connect to the database
            $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
            
            // Check database connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Search for the user in the database
            $sql = "SELECT id FROM signIn WHERE email ='$email' AND password = '$password'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // If the user is found in the database
                // Add data to the login table
                $row = $result->fetch_assoc();
                $userId = $row["id"];
                $sql_insert = "INSERT INTO login (user_id, email, password) VALUES ('$userId', '$email', '$password')";
                
                if ($conn->query($sql_insert) === TRUE) {
                    // After successfully inserting data, redirect to the booking page
                    header("Location: booking.php");
                    exit();
                } else {
                    echo "<script>alert('เกิดข้อผิดพลาดการเข้าสู่ระบบ'); window.location.href = 'login.php';</script>";
                }
            } else {
                // If the user is not found in the database, display a popup and link back to the login page
                echo "<script>alert('ไม่พบชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'); window.location.href = 'login.php';</script>";
            }

            // Close database connection
            $conn->close();
        }
        ?>
    </div>
</body>
</html>
