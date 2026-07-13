<?php
session_start();
include 'config.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการจองคิว</title>
    <style>
        /* CSS Styles ที่คุณใช้ในส่วนนี้ */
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
        background-color: #4CAF50; /* เปลี่ยนสีเป็นเขียว */
        color: white;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-back:hover {
        background-color: #45a049; /* เปลี่ยนสีเมื่อชี้เมาส์ */
    }
    </style>
</head>
<body>
    <div class="container">
        <h1>ประวัติการจองคิว</h1>

        <table>
            <thead>
                <tr>
                    <th>Id_Email</th>
                    <th>รายการทำผม</th>
                    <th>ชื่อพนักงาน</th>
                    <th>วันที่จอง</th>
                    <th>เวลาจอง</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // เชื่อมต่อฐานข้อมูล
                $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // คำสั่ง SQL เพื่อดึงข้อมูลการจองคิว
                $sql = "SELECT booking.email, services.menu, employees.name AS name, booking.date, booking.time
                FROM booking
                INNER JOIN logIn ON booking.email = logIn.id
                INNER JOIN services ON booking.menu = services.service_id
                INNER JOIN employees ON booking.epm_id = employees.emp_num";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    // แสดงผลข้อมูลการจองคิว
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["menu"] . "</td>";
                        echo "<td>" . $row["name"] . "</td>";
                        echo "<td>" . $row["date"] . "</td>";
                        echo "<td>" . $row["time"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No bookings found</td></tr>";
                    echo "<script>alert('ไม่พบข้อมูล'); window.location.href = 'back_office.php';</script>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>

        <!-- ปุ่มย้อนกลับ -->
        <a href="back_office.php" class="btn-back">ย้อนกลับ</a>

        
    </div>
</body>
</html>
