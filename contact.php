<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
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
            color: rgb(255, 255, 255);
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }
        .navbar a:hover {
            background-color: #ddd;
            color: rgb(84, 81, 78); /* เวลาคลิกสี */
        }
        p {
            color: #2a2828;;
            text-align: center;
            font-size: 25px;
            margin-top: 50px; 
            margin-left: 50px;
            font-family: Serif;
            font-weight: bold;
        }
        o, z {
            display: block; 
            font-family: Serif; 
            font-size: 20px; 
            margin-left: 50px;
            margin-top: 5px;
            text-align: center;

        }
        y {
            display: block; 
            font-family: Serif; 
            font-size: 20px; 
            margin-left: 50px;
            margin-top: 40px; 
            font-weight: bold;
            text-align: center;


        }
        z {
            font-family: Serif; 
            font-size: 20px; 
            margin-left: 50px;
            margin-top: 20px; 
            text-align: center;


        }
        .clock-icon {
            margin-right: 10px; 
        }
        .map-container {
            text-align: center;
            width: 100%; 
            height: 400px; 
            margin-top: 20px; 
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="home.php">หน้าหลัก</a>
        <a href="employees.php">สไตล์ลิสต์</a>
        <a href="services.php">รายการทำผม</a>
        <a href="login.php">จองคิว</a>
        <a href="contact.php">ติดต่อ</a>
    </div>
    <p>เวลาเปิดทำการ</p>
    <o><i class="far fa-clock clock-icon"></i> เปิดทุกวัน: 10:00 - 18:00</o>
    <y><i class="fas fa-phone-alt"></i>โทร: 123-456-7890</y>
    <z><i class="fas fa-map-marker-alt location-icon"></i> 600 Newark Shopping Ctr, Newark, NJ 19711</z>
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.30500019673!2d-74.11976322290536!3d40.6976637484252!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2suk!4v1638854526941!5m2!1sen!2suk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</body>
</html>