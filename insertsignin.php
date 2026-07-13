<?php
session_start();
include 'config.php';

// ตรวจสอบว่ามีการส่งข้อมูลแบบ POST มาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบและรับค่าจากฟอร์ม
    $first_name = $_POST['first_name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // เชื่อมต่อกับฐานข้อมูล
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
    
    // ตรวจสอบการเชื่อมต่อฐานข้อมูล
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // เพิ่มข้อมูลลงในฐานข้อมูล
    $sql = "INSERT INTO signIn (first_name, surname, email, password) VALUES ('$first_name', '$surname', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // หลังจากที่บันทึกข้อมูลเรียบร้อย ให้เปลี่ยนเส้นทางไปยังหน้า login
        echo "<script>alert('ทำการลงทะเบียนสำเร็จ'); window.location.href = 'login.php';</script>";
        //header("Location: login.php");
        exit(); // จบการทำงานของสคริปต์หลังจากใช้ header()
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด'); window.location.href = 'signin.php';</script>";
        //echo "เกิดข้อผิดพลาด: " . $conn->error;
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $conn->close();
}
?>