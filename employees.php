<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สไตล์ลิสต์</title>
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
        

        p,o,z,x {
            color: #696969   ; /* เปลี่ยนสีของข้อความใน h1 */
            font-size: 15px; /* เปลี่ยนขนาดข้อความใน h1 */
            margin-bottom: 30px; /* ระยะห่างด้านล่างของ h1 */
            font-family: Serif;
        }   
    
        /* CSS */
        .container {
    display: flex;
    flex-direction: column; /* กำหนดเรียงลำดับแนวตั้ง */
    align-items: center; /* จัดให้รูปภาพแสดงตรงกลางแนวนอน */
}

figure {
    margin: 0; /* ลบระยะขอบของ figure */
    text-align: center; /* จัดให้ข้อความแสดงตรงกลาง */
}

img {
    max-width: 40%;
    height: auto;
    border: 2px solid PeachPuff; /* เพิ่มเส้นกรอบดำ 2px รอบรูป */
    border-radius: 10px; /* เพิ่มขอบโค้งรอบรูป */
    margin: 10px; /* เพิ่มระยะห่างระหว่างรูปภาพ */
}


figcaption {
    text-align: center;
}

        
    </style>
</head>
<body>
    <!-- HTML -->
<div class="navbar">
    <a href="home.php">หน้าหลัก</a>
    <a href="employees.php">สไตล์ลิสต์</a>
    <a href="services.php">รายการทำผม</a>
    <a href="login.php">จองคิว</a>
    <a href="contact.php">ติดต่อ</a>
</div>

<!-- เพิ่มรูปภาพ -->
<div class="container">
<figure class="bordered-figure" style="margin-bottom: 20px;">
    <img src="toffy.jpg" alt="รูปที่ 1">
    <figcaption style="font-size: 20px; color: SaddleBrown;">ภัทรพร</figcaption>
    <p class="multiline">
        เป็นช่างทำผมที่มีประสบการณ์มากกว่า 20 ปีและมีบทบาทสำคัญในการทำงานหลังเวทีแฟชั่นชั้นนำ 
        นอกจากนี้แล้วคุณภัทรพรยังเคยทำงานเป็น Head Hair Stylist ให้กับนิตยสาร Elle และงานแฟชั่น
        Bangkok Fashion Week อีกทั้งยังเป็นผู้อำนวยการสร้างสรรค์และแบรนด์แอมแบสซาเดอร์ของ
        L’Oréal นานถึง 10 ปี และติดลิสต์ “Vogue 100: The Most Influential People in 
        Thai Fashion” หรือ “100 บุคคลผู้ทรงอิทธิพลในอุตสาหกรรมแฟชั่นในประเทศไทย” โดย Vogue 
        Thailand
    </p>
    <!-- เพิ่มปุ่ม "จอง" และเชื่อมไปยังหน้า booking.php -->
<a href="booking.php" style="display: inline-block; text-align: center; text-decoration: none; color: white; background-color: #993333; padding: 10px 20px; border-radius: 5px; margin-top: 10px;"><i class="fas fa-cut"></i> จอง</a>
</figure>

<figure class="bordered-figure" style="margin-bottom: 20px;">
        <img src="bam.jpg" alt="รูปที่ 2">
        <figcaption style="font-size: 20px; color: SaddleBrown;">ทิฐสรินทร์ </figcaption>
        <o class="multiline">
        เป็นหนึ่งในช่างทำผมระดับท็อปของประเทศ เขาเคยได้รับรางวัลอย่าง “Rising Hairstylist Award” และ 
        “Hairstyle Trend Leader Award” จากงาน Hairworld Festival 2013 และ 2015 ตามลำดับ 
        นอกจากนี้แล้วคุณทิฐสรินทร์ยังเคยเป็น Hairstylist ให้กับดาราดัง.
    </o>
     <!-- เพิ่มปุ่ม "จอง" และเชื่อมไปยังหน้า booking.php -->
     <a href="login.php" style="display: inline-block; text-align: center; text-decoration: none; color: white; background-color: #993333; padding: 10px 20px; border-radius: 5px; margin-top: 10px;">จอง</a>
</figure>

    <figure class="bordered-figure" style="margin-bottom: 20px;">
        <img src="mameaw.jpg" alt="รูปที่ 3">
        <figcaption style="font-size: 20px; color: SaddleBrown;">ชุตินันท์</figcaption>
        <z class="multiline">
        เป็นลูกครึ่งไทย-ฟิลิปปินส์ที่มีความหลงใหลในการทำผมตั้งแต่เด็กจนกระทั่งได้ไปเรียนการทำผมที่
        ต่างประเทศและกลับมาเปิดร้านที่ไทยซึ่งร้านของคุณมาร์คขึ้นชื่อเรื่องอุปกรณ์ทันสมัย การทำสีผม 
        และเชี่ยวชาญในการดูแลสุขภาพหนังศีรษะซึ่งทางร้านเคยให้บริการดาราดัง.
    </z>
    <!-- เพิ่มปุ่ม "จอง" และเชื่อมไปยังหน้า booking.php -->
    <a href="login.php" style="display: inline-block; text-align: center; text-decoration: none; color: white; background-color: #993333; padding: 10px 20px; border-radius: 5px; margin-top: 10px;">จอง</a>
</figure>

<figure class="bordered-figure" style="margin-bottom: 20px;">
    <img src="lookpla.jpg" alt="รูปที่ 4">
    <figcaption style="font-size: 20px; color: SaddleBrown;">ณัฐธิดา</figcaption>
    <style>
        .bordered-figure {
            border: 4px solid #996633;
            padding: 10px;
            border-radius: 10px;
            max-width: 50%;
            margin: 20px auto;
        }
        .multiline {
            white-space: pre-line;
        }
    </style>
    <x class="multiline">
        เริ่มต้นจากการเป็นเด็กฝึกงานก่อนที่จะไปเรียนต่อยอดที่สถาบันทำผมระดับโลก Sassoon Academy
        ที่ประเทศอังกฤษ คุณณัฐธิดามีประสบการณ์เป็นช่างทำผมกว่า 15 ปีในวงการบันเทิงและวงการแฟชั่นของไทย
        เช่นการร่วมงานกับ Vogue Thailand, Elle, Image, Lips, America’s Next Top Model
        และยังเคยเป็นแบรนด์พรีเซนเตอร์ให้กับ TRESemmé ในปี 2013 และ 2014 คุณณัฐธิดาชำนาญการทำ
        ผมสไตล์ Natural และ Funky.
    </x>
    <!-- เพิ่มปุ่ม "จอง" และเชื่อมไปยังหน้า booking.php -->
    <a href="login.php" style="display: inline-block; text-align: center; text-decoration: none; color: white; background-color: #993333; padding: 10px 20px; border-radius: 5px; margin-top: 10px;">จอง</a>
</figure>

</div>

</body>
</html>