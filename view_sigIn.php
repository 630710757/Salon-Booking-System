<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัตการลงทะเบียน</title>
    <style>
        /* CSS Styles from the provided code */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .btn-back {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ประวัติการลงทะเบียน</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>first_name</th>
                    <th>surname</th>
                    <th>email</th>
                    <th>password</th>
                </tr>
            </thead>
            <tbody>
            <?php

                // เชื่อมต่อฐานข้อมูล
                $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);


                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }


                $sql = "SELECT * FROM signIn"; // ดึงข้อมูลจากตาราง sign_in แทน
                $result = $conn->query($sql);


                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>"; 
                    echo "<td>" . $row["first_name"] . "</td>"; 
                    echo "<td>" . $row["surname"] . "</td>";
                    echo "<td>" . $row["email"] . "</td>"; 
                    echo "<td>" . $row["password"] . "</td>"; 
                    echo "<tr>";
                    }

                    
                }else {
                        //echo "ไม่พบข้อมูล";
                        echo "<script>alert('ไม่พบข้อมูลการลงทะเบียน'); window.location.href = 'view_sigIn.php';</script>";
                    }
                
        $conn->close();
        ?>
            </tbody>
        </table>
        
        <!-- Back button -->
        <a href="back_office.php" class="btn-back">ย้อนกลับ</a>
    </div>
</body>
</html>
