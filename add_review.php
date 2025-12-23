<?php
include 'db.php';
session_start();

// ตรวจสอบล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['post_id'])) {
    header("Location: index.php");
    exit;
}

$post_id = $_GET['post_id'];

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $text = $_POST['review_text'];
    $score = $_POST['score'];
    $user_id = $_SESSION['user_id'];

    if(!empty($text) && !empty($score) && $score >= 1 && $score <= 10){
        $stmt = $conn->prepare("INSERT INTO reviews (post_id, user_id, review_text, score) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisi", $post_id, $user_id, $text, $score);
        if($stmt->execute()){
            $success = "✅ รีวิวของคุณถูกส่งเรียบร้อย!";
        } else {
            $error = "❌ เกิดข้อผิดพลาดในการส่งรีวิว!";
        }
        $stmt->close();
    } else {
        $error = "❌ กรุณากรอกข้อความรีวิวและคะแนนให้ถูกต้อง (1-10)";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>รีวิวสินค้า</title>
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
      width: 400px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
      text-align: center;
      animation: fadeIn 0.6s ease;
      position: relative;
    }

    textarea, #text, input[type=number] {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: none;
      border-radius: 5px;
      font-size: 14px;
      outline: none;
    }

    textarea { resize: vertical; min-height: 80px; }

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
      margin-top: 10px;
    }

    #button:hover { background-color: #ddd; }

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
      <div style="font-size: 20px; margin: 10px; color: white;">รีวิวสินค้า</div>

      <?php if(!empty($error)): ?>
        <div class="error" id="messageBox"><?php echo $error; ?></div>
      <?php endif; ?>

      <?php if(!empty($success)): ?>
        <div class="success" id="messageBox"><?php echo $success; ?></div>
      <?php endif; ?>

      <textarea name="review_text" placeholder="พิมพ์รีวิวของคุณ..." required></textarea><br><br>
      <input type="number" name="score" min="1" max="10" placeholder="คะแนน (1-10)" required><br><br>

      <input id="button" type="submit" value="ส่งรีวิว"><br><br>
      <a href="index.php">กลับไปหน้าแรก</a><br><br>
    </form>
  </div>

  <script>
    const messageBox = document.getElementById('messageBox');
    if (messageBox) {
      setTimeout(() => { messageBox.style.display = 'none'; }, 3000);
    }
  </script>
</body>
</html>
