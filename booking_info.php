<?php
session_start();
include 'config.php';

// เชื่อมต่อกับฐานข้อมูล
$conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if ($conn->connect_error) {
    error_log("Failed to connect to database: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

// ดึงข้อมูลการจองคิวล่าสุดจากตาราง 'booking'
$sqlLatestBooking = "SELECT * FROM booking ORDER BY book_id DESC LIMIT 1";
$resultLatestBooking = $conn->query($sqlLatestBooking);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลการจองคิว</title>
    <style>
        /* CSS Styles ที่คุณใช้ในส่วนนี้ */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }

        .container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            margin: 0;
            padding-bottom: 10px;
        }

        .btn-home {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #eac254;
            /* สีเหลือง */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-home:hover {
            background-color: #d4b33f;
            /* สีเหลืองเข้มเมื่อชี้เมาส์ */
        }
    </style>
    </style>
</head>

<body>
    <div class="container">
        <?php
        session_start();
        include 'config.php';

        // เชื่อมต่อกับฐานข้อมูล
        $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);

        // ตรวจสอบการเชื่อมต่อฐานข้อมูล
        if ($conn->connect_error) {
            error_log("Failed to connect to database: " . $conn->connect_error);
            die("Connection failed: " . $conn->connect_error);
        }

        // ดึงข้อมูลการจองคิวล่าสุดจากตาราง 'booking'
        $sqlLatestBooking = "SELECT * FROM booking ORDER BY book_id DESC LIMIT 1";
        $resultLatestBooking = $conn->query($sqlLatestBooking);

        if ($resultLatestBooking->num_rows > 0) {
            $rowLatestBooking = $resultLatestBooking->fetch_assoc();

            // ดึงชื่ออีเมลล์จากตาราง 'login' ที่เกี่ยวข้องกับการจองคิวล่าสุด
            $latestEmail = $rowLatestBooking['email'];

            // ดึงชื่อเมนูจากตาราง 'services' โดยใช้ ID เมนูจากการจองคิวล่าสุด
            $menuId = $rowLatestBooking['menu'];
            $sqlMenu = "SELECT menu FROM services WHERE service_id = '$menuId'";
            $resultMenu = $conn->query($sqlMenu);
            $rowMenu = $resultMenu->fetch_assoc();
            $menuName = $rowMenu['menu'];

            // ดึงชื่อพนักงานจากตาราง 'employees' โดยใช้ ID พนักงานจากการจองคิวล่าสุด
            $employeeId = $rowLatestBooking['epm_id'];
            $sqlEmployee = "SELECT name FROM employees WHERE emp_num = '$employeeId'";
            $resultEmployee = $conn->query($sqlEmployee);
            $rowEmployee = $resultEmployee->fetch_assoc();
            $employeeName = $rowEmployee['name'];

            // แสดงข้อมูลการจองคิวล่าสุด
            echo "<h2>ข้อมูลการจองคิว</h2>";
            echo "<p><strong>Email_ID:</strong> " . $latestEmail . "</p>";
            echo "<p><strong>Menu:</strong> " . $menuName . "</p>";
            echo "<p><strong>Employee:</strong> " . $employeeName . "</p>";
            echo "<p><strong>Date:</strong> " . $rowLatestBooking["date"] . "</p>";
            echo "<p><strong>Time:</strong> " . $rowLatestBooking["time"] . "</p>";
            // เพิ่มปุ่มกลับไปยังหน้าหลัก
            echo "<button onclick=\"window.location.href='home.php'\" class='btn-home'>กลับสู่หน้าหลัก</button>";
        } else {
            // ถ้าไม่พบข้อมูลการจองคิว
            echo "<script>alert('ไม่พบข้อมูลการจองคิว'); window.location.href = 'booking.php';</script>";
        }
        ?>
    </div>
</body>

</html>