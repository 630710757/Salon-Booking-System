<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลรายการทำผม</title>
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

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .btn-edit, .btn-delete, .btn-add, .btn-back {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            color: white;
        }

        .btn-edit, .btn-delete, .btn-back {
            background-color: #f44336;
        }

        .btn-add {
            background-color: #008CBA;
        }

        .btn-back {
            background-color: #4CAF50;
            display: block;
            margin: 20px auto;
            width: 120px; /* เพิ่มความกว้างของปุ่ม */
        }

        .btn-back-container {
            text-align: center; /* จัดเรียงปุ่มไปตรงกลาง */
            margin-top: 20px; /* เพิ่มช่องว่างด้านบน */
        }

        .btn-edit:hover, .btn-delete:hover, .btn-add:hover, .btn-back:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>ข้อมูลรายการทำผม</h2>
        <a href="process_insert_menu.php" class="btn-add">เพิ่มรายการ</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อรายการทำผม</th>
                    <th>ราคา</th>
                    <th>รายละเอียดทำผม</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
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
                        echo "<tr>";
                        echo "<td>" . $row['service_id'] . "</td>";
                        echo "<td>" . $row['menu'] . "</td>";
                        echo "<td>" . $row['price'] . "</td>";
                        echo "<td>" . $row['description'] . "</td>";
                        echo "<td>";
                        echo "<a href='edit_menu.php?id=" . $row['service_id'] . "' class='btn-edit'>แก้ไข</a>";
                        echo "<a href='delete_menu.php?id=" . $row['service_id'] . "' class='btn-delete' onclick='return confirm(\"คุณต้องการลบรายการนี้ใช่หรือไม่?\");'>ลบ</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    //echo "<tr><td colspan='5'>ไม่พบรายการเมนู</td></tr>";
                    echo "<script>alert('ไม่พบข้อมูลรายการทำผม'); window.location.href = 'view_menu.php';</script>";
                }
                ?>
            </tbody>
        </table>
        <div class="btn-back-container">
            <a href="back_office.php" class="btn-back">ย้อนกลับ</a>
        </div>
    </div>
</body>
</html>
