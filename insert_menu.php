<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $menu = $_POST['menu'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // เชื่อมต่อกับฐานข้อมูล
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);

    // ตรวจสอบการเชื่อมต่อฐานข้อมูล
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // เพิ่มข้อมูลเมนูลงในฐานข้อมูล
    $sql = "INSERT INTO services (menu, price, description) VALUES ('$menu', '$price', '$description')";

    if ($conn->query($sql) === TRUE) {
        // เมื่อเพิ่มข้อมูลเมนูเสร็จสิ้นให้ redirect ไปยังหน้าที่ต้องการ
        header("Location: view_menu.php");
        exit;
    } else {
        //echo "Error: " . $sql . "<br>" . $conn->error;
        echo "<script>alert('เกิดข้อผิดพลาดการเพิ่มรายการทำผม'); window.location.href = 'process_insert_menu.php';</script>";
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $conn->close();
}
?>
