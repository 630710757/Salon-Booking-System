<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการทำผม</title>
    <style>
        /* CSS Styles ที่คุณใช้ในส่วนนี้ */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e6d9be; /* เปลี่ยนสีพื้นหลัง */
        }

        .navbar {
            background-color: #eac254;
            overflow: hidden;
            display: flex; 
            justify-content: center; 
        }

        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            transition: background-color 0.3s; 
        }

        .navbar a:hover {
            background-color: #ddd;
            color: rgb(84, 81, 78);
        }

        .container {
            max-width: 800px;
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

        .menu-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            padding: 10px;
            background-color: #f9f9f9;
        }

        .menu-item p {
            margin: 5px 0;
        }
        .booking-button {
    text-align: center;
    margin-top: 10px; /* ปรับตำแหน่งของปุ่มให้ห่างจากข้อความเมนู */
}

.booking-button a {
    display: inline-block;
    padding: 8px 16px;
    background-color: #eac254 ; /* สีแดง */
    color: white;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 16px;
}

.booking-button a:hover {
    background-color: #FF9933; 
}

    </style>
</head>
<body>
<div class="navbar">
    <a href="home.php">หน้าหลัก</a>
    <a href="employees.php">สไตล์ลิสต์</a>
    <a href="services.php">รายการทำผม</a>
    <a href="login.php">จองคิว</a> <!-- เพิ่มลิงก์ไปยังหน้า "จองคิว" -->
    <a href="contact.php">ติดต่อ</a>
</div>
<div class="container">
    <h2>รายการทำผม</h2>
    <?php
    // เชื่อมต่อฐานข้อมูล
    include 'config.php';
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // ดึงข้อมูลเมนูจากฐานข้อมูล
    $sql = "SELECT * FROM services";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='menu-item'>";
            echo "<p><strong>ชื่อเมนู:</strong> " . $row['menu'] . "</p>";
            echo "<p><strong>ราคา:</strong> " . $row['price'] . " บาท</p>";
            echo "<p><strong>คำอธิบายเมนู:</strong> " . $row['description'] . "</p>";
            echo "<div class='booking-button'><a href='login.php'>จองคิว</a></div>";

            echo "</div>";
        }
    } else {
        echo "<p>ไม่พบรายการเมนู</p>";
    }
    ?>
</div>
</body>
</html>