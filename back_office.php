<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบหลังบ้าน</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 50px;
        }

        ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
            display: flex; /* เพิ่ม */
            flex-direction: column; /* เพิ่ม */
        }

        li {
            margin: 10px 0; /* เพิ่ม */
        }

        a {
            display: block; /* แสดงปุ่มเป็นบล็อก */
            width: 200px; /* กำหนดความกว้างของปุ่ม */
            margin: 10px auto; /* จัดตำแหน่งปุ่มให้อยู่ตรงกลาง */
            padding: 10px; /* เพิ่มช่องว่างรอบขอบของปุ่ม */
            background-color: #4CAF50; /* สีพื้นหลังของปุ่ม */
            color: white; /* สีข้อความในปุ่ม */
            text-align: center; /* จัดข้อความให้อยู่ตรงกลางของปุ่ม */
            text-decoration: none; /* ไม่ให้มี underline ใต้ข้อความ */
            border: none; /* ไม่มีเส้นขอบบริเวณปุ่ม */
            border-radius: 5px; /* ทำให้มีขอบมนเหมือนวงกลม */
            transition: background-color 0.3s; 
        }

        a:hover {
            background-color: #555;
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-top: 50px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #ddd;
        }

        td {
            text-align: center;
        }
    </style>
</head>
<body>
    <div>
        <h1>ระบบหลังบ้าน</h1>
        <!-- เพิ่มปุ่มรายการเมนู -->
        <ul>
            <li><a href="view_sigIn.php">ข้อมูลSign in</a></li>
            <li><a href="view_longin.php">ข้อมูลLog in</a></li>
            <li><a href="view_menu.php">ข้อมูลรายการทำผม</a></li>
            <li><a href="booking_history.php">ประวัติการจองคิว</a></li>
        </ul>
    </div>
</body>
</html>