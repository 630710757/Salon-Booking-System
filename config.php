
<?php

//$base_url = "http://localhost/salon";

$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "salon";
$port = 3308;

// สร้างการเชื่อมต่อ
$conn = new mysqli($host,$dbuser,$dbpass,$dbname,$port);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
//echo "Connected successfully";

// หยุดการเชื่อมต่อ
$conn->close();
?>