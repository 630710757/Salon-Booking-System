<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background-color: #fff;
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #eac254;
            color: white;
            padding: 10px 0;
            margin: 10px 0;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <form action="insertlogin.php" method="post">
        <h2>Log in</h2>
        <label for="email">อีเมล:</label>
        <input type="email" name="email" required>
        <label for="password">รหัสผ่าน:</label>
        <input type="password" name="password" required>
        <input type="submit" value="เข้าสู่ระบบ">

        <p>ยังไม่มีบัญชี <a href="signin.php">ลงทะเบียน</a></p>
        <a href="home.php">&#8592; ย้อนกลับไปหน้าหลัก</a>

    </form>
</body>
</html>