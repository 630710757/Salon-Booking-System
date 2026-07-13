<?php
// เชื่อมต่อฐานข้อมูล
include 'config.php';
$conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งค่าไอดีเมนูและข้อมูลเมนูมาหรือไม่
if(isset($_POST['service_id']) && isset($_POST['menu_name']) && isset($_POST['price']) && isset($_POST['description'])) {
    // รับค่าไอดีเมนูและข้อมูลเมนูจากฟอร์ม
    $menu_id = $_POST['service_id'];
    $menu_name = $_POST['menu_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // สร้างคำสั่ง SQL สำหรับอัปเดตข้อมูลเมนู
    $sql = "UPDATE services SET menu='$menu_name', price='$price', description='$description' WHERE service_id='$menu_id'";
    
    // ทำการอัปเดตข้อมูล
    if ($conn->query($sql) === TRUE) {
        //echo "อัปเดตข้อมูลเมนูเรียบร้อยแล้ว";
        // ให้เพิ่มการเปลี่ยนเส้นทางไปยังหน้าที่ต้องการหลังจากอัปเดตข้อมูลเรียบร้อยแล้ว
        header("Location: view_menu.php");
    } else {
        //echo "เกิดข้อผิดพลาดในการอัปเดตข้อมูลเมนู: " . $conn->error;
        echo "<script>alert('ไม่พบข้อมูลการเพิ่มรายการ'); window.location.href = 'view_menu.php';</script>";
    }
} else {
    //echo "ไม่สามารถอัปเดตข้อมูลเมนูได้ ข้อมูลไม่ครบถ้วนหรือไม่ถูกต้อง";
    echo "<script>alert('ไม่พบข้อมูลการเพิ่มรายการ หรือข้อมูลไม่ถูกต้อง'); window.location.href = 'view_menu.php';</script>";
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
