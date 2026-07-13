<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลเมนู</title>
    <style>
        /* CSS Styles ที่คุณใช้ในส่วนนี้ */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }

        .container {
            max-width: 600px;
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

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>แก้ไขข้อมูลเมนู</h2>
        <?php
        // เชื่อมต่อฐานข้อมูล
        include 'config.php';
        $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // ตรวจสอบว่ามีการส่งค่าไอดีเมนูมาหรือไม่
        if(isset($_GET['id'])) {
            // รับค่าไอดีเมนูจาก URL parameter
            $menu_id = $_GET['id'];

            // สร้างคำสั่ง SQL สำหรับดึงข้อมูลเมนู
            $sql = "SELECT * FROM services WHERE service_id='$menu_id'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                ?>
                <form action="update_menu.php" method="POST">
                    <input type="hidden" name="service_id" value="<?php echo $row['service_id']; ?>">
                    <label for="menu_name">ชื่อรายการทำผม:</label>
                    <input type="text" name="menu_name" value="<?php echo $row['menu']; ?>">
                    <label for="price">ราคา:</label>
                    <input type="number" name="price" value="<?php echo $row['price']; ?>">
                    <label for="description">รายละเอียดทำผม:</label>
                    <textarea name="description"><?php echo $row['description']; ?></textarea>
                    <button type="submit">บันทึก</button>
                </form>
                <?php
            } else {
                //echo "ไม่พบข้อมูลเมนูที่ต้องการแก้ไข";
                echo "<script>alert('ไม่พบข้อมูลเมนูที่ต้องการแก้ไข'); window.location.href = 'view_login.php';</script>";
            }
        } else {
            //echo "ไม่มีไอดีเมนูที่ระบุ";
            echo "<script>alert('ไม่มีไอดีเมนูที่ระบุ'); window.location.href = 'view_login.php';</script>";
        }

        // ปิดการเชื่อมต่อฐานข้อมูล
        $conn->close();
        ?>
    </div>
</body>
</html>
