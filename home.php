<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าหลัก</title>
    <style>
        /* CSS code in the head section */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e6d9be; /* Change background color */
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
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            transition: background-color 0.3s; /* Add animation on hover */
        }

        .navbar a:hover {
            background-color: #ddd;
            color: rgb(84, 81, 78);
        }

        /* Center-align text */
        .content {
            text-align: center; 
            margin-top: 1vh; 
            color: rgb(231, 163, 80); 
            padding: 20px; 
            position: relative; 
        }

        h1 {
            color: #ffffff;
            font-size: 45px; 
            margin-bottom: 40px; 
            font-family: Serif;
            text-shadow: -1px -1px 0 #000, 1px -1px 0 #000, -1px 1px 0 #000, 1px 1px 0 #000;
        }   

        p {
            color: #a97c1b; 
            font-size: 22px; 
            margin-bottom: 30px;
            font-family: Serif;
            text-shadow: -1px -1px 0 #ffffff, 1px -1px 0 #ffffff, -1px 1px 0 #ffffff, 1px 1px 0 #ffffff;
        }

        img {
            width: 60%; 
            height: auto; 
            margin-bottom: 20px; 
            display: block; 
            margin-left: auto; 
            margin-right: auto; 
            position: relative; 
            border: 5px solid #ffffff; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }

        .image-with-text {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .image-with-text img {
            width: 60%; 
            height: auto; 
            margin-right: 20px; 
            position: relative; 
            border: 5px solid #ffffff; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }

        .image-with-text p {
            flex: 1; 
            margin: 0; 
            font-size: 24px; 
        }
        
        /* Sign In and Log In buttons */
        .login-buttons {
            margin-top: 20px; /* Margin top of buttons */
        }

        .login-buttons a {
            display: block; 
            width: 100px;
            height: 40px;
            margin: 10px auto; 
            padding: 10px; 
            background-color: #4CAF50; 
            color: white; 
            text-align: center; 
            text-decoration: none; 
            border: none; 
            border-radius: 5px; 
            transition: background-color 0.3s; 
            font-size: 18px; 
            line-height: 40px; 
        }

        .login-buttons a:hover {
            background-color: #45a049; /* Change button background color on hover */
        }
        
    </style>
</head>
<body onload="showSlides()">
    <div class="navbar">
        <a href="home.php">หน้าหลัก</a>
        <a href="employees.php">สไตล์ลิสต์</a>
        <a href="services.php">รายการทำผม</a>
        <a href="login.php">จองคิว</a>
        <a href="contact.php">ติดต่อ</a>
    </div>
    <section id="หน้าหลัก">
        <div class="content">
            <p>ยินดีต้อนรับ</p>
            <h1>-Maruay Hair Salons-</h1>
            <!-- Sign In and Log In buttons -->
            <div class="login-buttons">
                <a href="signin.php">Sign In</a><br>
            </div>
            <!-- Other codes you have -->
            <img src="assets/img/home1.jpg" alt="Hair Salon Image">
            <div class="image-with-text">
            <p>ภายในร้าน</p>
                <img class="slide-image" src="assets/img/home2.jpg" alt="Hair Salon Image">
                <img class="slide-image" src="assets/img/home4.jpg" alt="Hair Salon Image">
                <img class="slide-image" src="assets/img/home5.jpg" alt="Hair Salon Image">
                <button onclick="plusSlides(-1)">❮</button> <!-- Backward button -->
                <button onclick="plusSlides(1)">❯</button> <!-- Forward button -->
            </div>
            <div class="image-with-text">
                <p>ผลิตภัณฑ์ที่ใช้บริการ</p>
                <img src="assets/img/home6.jpg" alt="Hair Salon Image">
            </div>
        </div>
    </section>

    <script>
        var slideIndex = 0;
        showSlides();

        function showSlides() {
            var i;
            var slides = document.querySelectorAll('.image-with-text .slide-image');
            
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            
            slideIndex++;
            
            if (slideIndex > slides.length) {slideIndex = 1}    
            
            slides[slideIndex - 1].style.display = "block";  
           
        }

        // Function to add or subtract slides
        function plusSlides(n) {
            showSlides(slideIndex += n);
        }
    </script>
</body>
</html>