<?php
include 'db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(!empty($name) && !empty($age) && !empty($email) && !empty($_POST['password'])){
        // ตรวจสอบอีเมลซ้ำ
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = "❌ อีเมลนี้ถูกใช้แล้ว!";
        } else {
            $conn->query("INSERT INTO users (name, age, email, password) VALUES ('$name','$age','$email','$password')");
            $success = "✅ สมัครสมาชิกสำเร็จ! <a href='login.php'>ล็อกอินที่นี่</a>";
        }
    } else {
        $error = "❌ กรุณากรอกข้อมูลให้ครบถ้วน!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Signup</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #000;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    #box {
      background-color: #111;
      width: 300px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
      text-align: center;
      animation: fadeIn 0.6s ease;
      position: relative;
    }

    #text {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      outline: none;
    }

    #button {
      width: 100%;
      padding: 10px;
      background-color: #fff;
      color: #000;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: 0.3s;
    }

    #button:hover {
      background-color: #ddd;
    }

    a {
      color: #fff;
      text-decoration: underline;
      font-size: 14px;
    }

    .error, .success {
      padding: 8px;
      border-radius: 5px;
      margin-bottom: 10px;
      font-size: 14px;
      animation: shake 0.4s ease, fadeOut 3s forwards;
    }

    .error { color: #ff6666; background: rgba(255, 255, 255, 0.1); }
    .success { color: #66ff66; background: rgba(255, 255, 255, 0.1); }

    @keyframes shake {
      0% { transform: translateX(0); }
      20% { transform: translateX(-8px); }
      40% { transform: translateX(8px); }
      60% { transform: translateX(-5px); }
      80% { transform: translateX(5px); }
      100% { transform: translateX(0); }
    }

    @keyframes fadeOut {
      0% { opacity: 1; }
      70% { opacity: 1; }
      100% { opacity: 0; visibility: hidden; }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div id="box">
    <form method="POST">
      <div style="font-size: 20px; margin: 10px; color: white;">Signup</div>

      <?php if(!empty($error)): ?>
        <div class="error" id="messageBox"><?php echo $error; ?></div>
      <?php endif; ?>

      <?php if(!empty($success)): ?>
        <div class="success" id="messageBox"><?php echo $success; ?></div>
      <?php endif; ?>

      <input id="text" type="text" name="name" placeholder="ชื่อ" required><br><br>
      <input id="text" type="number" name="age" placeholder="อายุ" required><br><br>
      <input id="text" type="email" name="email" placeholder="อีเมล" required><br><br>
      <input id="text" type="password" name="password" placeholder="รหัสผ่าน" required><br><br>

      <input id="button" type="submit" value="สมัครสมาชิก"><br><br>

      <a href="login.php">ไปหน้า Login</a><br><br>
    </form>
  </div>

  <script>
    const messageBox = document.getElementById('messageBox');
    if (messageBox) {
      setTimeout(() => {
        messageBox.style.display = 'none';
      }, 3000);
    }
  </script>
</body>
</html>
