<?php
// เชื่อมต่อฐานข้อมูล
include 'config.php';


// ตรวจสอบว่ามีการส่งค่าไอดีเมนูมาหรือไม่
if(isset($_GET['id'])) {
    // รับค่าไอดีเมนูจาก URL parameter
    $menu_id = $_GET['id'];

    // เชื่อมต่อกับฐานข้อมูล
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);

    // ตรวจสอบการเชื่อมต่อฐานข้อมูล
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // สร้างคำสั่ง SQL สำหรับลบข้อมูลเมนู
    $sql = "DELETE FROM services WHERE service_id='$menu_id'";
    
    // ทำการลบข้อมูล
    if ($conn->query($sql) === TRUE) {
        //echo "ลบรายการเมนูเรียบร้อยแล้ว";
        header("Location: view_menu.php"); // ไปยังหน้าที่แสดงรายการเมนูหลังจากลบเสร็จ
    } else {
        //echo "เกิดข้อผิดพลาดในการลบรายการเมนู: " . $conn->error;
        echo "<script>alert('เกิดข้อผิดพลาดในการลบรายการเมนู'); window.location.href = 'view_login.php';</script>";
    }
} else {
    //echo "ไม่สามารถลบรายการเมนูได้ ไม่มีไอดีเมนูที่ระบุ";
    echo "<script>alert('ไม่สามารถลบรายการเมนูได้'); window.location.href = 'view_login.php';</script>";
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>