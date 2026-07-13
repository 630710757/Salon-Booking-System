

<?php
session_start();
include 'config.php';
$conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>กรอกข้อมูล</title>
  <link rel="stylesheet" href="styles.css">
  <style>
  /* CSS Styles ที่ใช้ในส่วนนี้ */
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
    .container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .booking-form {
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      width: 400px;
      text-align: center;
      background-color: #fff; /* เปลี่ยนสีพื้นหลังของฟอร์ม */
      margin-top: 50px;
    }
    .booking-form label {
      display: block;
      margin-bottom: 10px;
    }
    .booking-form select,
    .booking-form input[type="date"] {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
      font-size: 16px;
    }
    .booking-form button {
      background-color: #4CAF50;
      color: white;
      padding: 14px 20px;
      margin: 8px 0;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }
    .booking-form button:hover {
      background-color: #45a049;
    }
  </style>

</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <a href="home.php">หน้าหลัก</a>
    <a href="employees.php">สไตล์ลิสต์</a>
    <a href="services.php">รายการทำผม</a>
    <a href="booking.php">จองคิว</a>
    <a href="contact.php">ติดต่อ</a>
  </div>

  <!-- Booking Form -->
  <div class="container">
    <h2>กรอกข้อมูล</h2>
    <div class="login-links">
      
    </div>
    <form id="bookingForm" class="booking-form" action="submit_booking.php" method="post">


    <label for="email">email:</label>
      <select  name="email" required>
        <?php
          // Connect to database
          include 'config.php';
          $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
          if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
          }
          
          // Fetch logIn data
          $sqlemail = "SELECT DISTINCT id, email FROM logIn ";
          $resultemail = $conn->query($sqlemail);
          if ($resultemail->num_rows > 0) {
              while($row = $resultemail->fetch_assoc()) {
                  echo "<option value='" . $row["id"] . "'>" . $row["email"] . "</option>";
              }
          }

          $conn->close();

          
        ?>

    
      
      </select>

      <label for="menu">Menu:</label>
      <select name="menu" required>
        <?php
          // Connect to database
          $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
          if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
          }

          // Fetch services data
          $sqlServices = "SELECT service_id, menu FROM services";
          $resultServices = $conn->query($sqlServices);

          if ($resultServices->num_rows > 0) {
              while($row = $resultServices->fetch_assoc()) {
                  echo "<option value='" . $row["service_id"] . "'>" . $row["menu"] . "</option>";
              }
          }
            
          $conn->close();
        ?>
      </select>
      <label for="employee">Employee:</label>
      <select  name="employee" required>
        <?php
          // Connect to database
          include 'config.php';
          $conn = new mysqli($host, $dbuser, $dbpass, $dbname, $port);
          if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
          }

          // Fetch employees data
          $sqlEmployees = "SELECT emp_num, name FROM employees";
          $resultEmployees = $conn->query($sqlEmployees);

          if ($resultEmployees->num_rows > 0) {
              while($row = $resultEmployees->fetch_assoc()) {
                  echo "<option value='" . $row["emp_num"] . "'>" . $row["name"] . "</option>";
              }
          }

          $conn->close();
        ?>
      
      </select>
      <label for="date">Date:</label>
      <input type="date" name="date" required>
      
      <label for="time">Time:</label>
      <select name="time" required>
        <?php
          // Define opening hours
          $openingHours = [
            "Monday" => ["10:00", "18:00"],
            "Tuesday" => ["10:00", "18:00"],
            "Wednesday" => ["10:00", "18:00"],
            "Thursday" => ["10:00", "18:00"],
            "Friday" => ["10:00", "18:00"],
            "Saturday" => ["09:00", "18:00"],
            "Sunday" => ["09:00", "18:00"]
          ];

          function generateTimeOptions($start, $end, $interval = "60") {
            $timeFormat = "H:i";
            $startTime = strtotime($start);
            $endTime = strtotime($end);
            $timeOptions = "";
            $currentDay = date("l");
            // If the start time is on Saturday or Sunday, set the start time accordingly
            if ($currentDay == "Saturday" || $currentDay == "Sunday") {
                $startTime = strtotime("09:00");
            }
            while ($startTime <= $endTime) {
                $timeOptions .= "<option value='" . date($timeFormat, $startTime) . "'>" . date($timeFormat, $startTime) . "</option>";
                $startTime += ($interval * 60);
            }
            return $timeOptions;
          }

          // Get current day
          $currentDay = date("l");
          // If current day is within opening hours
          if (array_key_exists($currentDay, $openingHours)) {
            echo generateTimeOptions($openingHours[$currentDay][0], $openingHours[$currentDay][1]);
          }
          // If not within opening hours, display all opening hours
          else {
            echo generateTimeOptions("09:00", "18:00");
          }
        ?>
      </select>
      
      <button type="submit">Book Appointment</button>
    </form>
    <div id="message"></div>
  </div>

  <!-- Script -->
  <script src="script.js"></script>
</body>
</html>