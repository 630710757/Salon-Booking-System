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

// ตรวจสอบว่ามีการส่งข้อมูลแบบ POST มาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบและรับค่าจากฟอร์ม
    $email = $_POST['email'];
    $menu = $_POST['menu'];
    $employee = $_POST['employee'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    // ตรวจสอบว่ามีการจองพนักงานในวันและเวลาเหล่านี้หรือไม่
    $sqlCheckBooking = "SELECT * FROM booking WHERE epm_id = '$employee' AND date = '$date' AND time = '$time'";
    $resultCheckBooking = $conn->query($sqlCheckBooking);

    if ($resultCheckBooking->num_rows > 0) {
        // ถ้าพนักงานถูกจองไปแล้วในเวลาและวันที่ที่เลือก
        echo "<script>alert('พนักงานคนนี้ถูกจองไปแล้วในเวลาและวันที่ที่คุณเลือก กรุณาเลือกวันและเวลาใหม่หรือเลือกพนักงานคนอื่น'); window.location.href = 'booking.php';</script>";
    } else {
        // ถ้าพนักงานยังไม่ถูกจองในเวลาและวันที่ที่เลือก
        // ทำการบันทึกข้อมูลการจองคิวลงในฐานข้อมูล
        $sqlInsertBooking = "INSERT INTO booking (email , menu , epm_id , date, time) VALUES ('$email', '$menu', $employee,'$date', '$time')";
        if ($conn->query($sqlInsertBooking) === TRUE) {
            // บันทึกข้อมูลการจองคิวสำเร็จ
            echo "<script>alert('บันทึกข้อมูลการจองคิวสำเร็จ'); window.location.href = 'booking_info.php';</script>";
        } else {
            // มีข้อผิดพลาดเกิดขึ้นในการบันทึกข้อมูลการจองคิว
            //echo "เกิดข้อผิดพลาดในการบันทึกข้อมูลการจองคิว: " . $conn->error;
            echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกข้อมูลการจองคิว'); window.location.href = 'booking.php';</script>";
        }
    }

    // ปิดการเชื่อมต่อฐานข้อมูล
    $conn->close();
}
?>
