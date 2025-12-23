<?php
include 'db.php';
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!empty($email) && !empty($password)){
        $result = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ รหัสผ่านไม่ถูกต้อง!";
            }
        } else {
            $error = "❌ ไม่พบผู้ใช้!";
        }
    } else {
        $error = "❌ กรุณากรอกอีเมลและรหัสผ่าน!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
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

    .error {
      color: #ff6666;
      background: rgba(255, 255, 255, 0.1);
      padding: 8px;
      border-radius: 5px;
      margin-bottom: 10px;
      font-size: 14px;
      animation: shake 0.4s ease, fadeOut 3s forwards;
    }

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
    <form method="post">
      <div style="font-size: 20px; margin: 10px; color: white;">Login</div>

      <?php if(!empty($error)): ?>
        <div class="error" id="errorBox"><?php echo $error; ?></div>
      <?php endif; ?>

      <input id="text" type="email" name="email" placeholder="Email" required><br><br>
      <input id="text" type="password" name="password" placeholder="Password" required><br><br>

      <input id="button" type="submit" value="Login"><br><br>

      <a href="signup.php">สมัครสมาชิก</a><br><br>
    </form>
  </div>

  <script>
    const errorBox = document.getElementById('errorBox');
    if (errorBox) {
      setTimeout(() => {
        errorBox.style.display = 'none';
      }, 2000);
    }
  </script>
</body>
</html>
