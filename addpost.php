<?php
include 'db.php';
session_start();

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";
$image_preview = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_name = trim($_POST['product_name']);
    $product_detail = trim($_POST['product_detail']);
    $created_at = date('Y-m-d H:i:s');

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

        $image_name = time() . "_" . basename($_FILES["product_image"]["name"]);
        $target_file = $target_dir . $image_name;

        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                $stmt = $conn->prepare("INSERT INTO posts (user_id, product_name, product_image, product_detail, created_at) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("issss", $user_id, $product_name, $image_name, $product_detail, $created_at);

                if ($stmt->execute()) {
                    $success = "✅ เพิ่มโพสต์สำเร็จ!";
                    $image_preview = $target_file;
                } else {
                    $error = "❌ เกิดข้อผิดพลาด: " . $conn->error;
                }

                $stmt->close();
            } else { $error = "❌ ไม่สามารถอัปโหลดไฟล์ภาพได้"; }
        } else { $error = "❌ ไฟล์นี้ไม่ใช่รูปภาพ"; }
    } else { $error = "❌ กรุณาเลือกรูปภาพ"; }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มโพสต์สินค้า</title>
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
        box-shadow: 0 0 20px rgba(255,255,255,0.2);
        text-align: center;
        animation: fadeIn 0.6s ease;
        position: relative;
    }
    input, textarea, button {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 5px;
        border: none;
        font-size: 14px;
        outline: none;
    }
    textarea { resize: vertical; min-height: 80px; }
    button {
        background-color: #fff;
        color: #000;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover { background-color: #ddd; }
    a { color: #fff; text-decoration: underline; font-size: 14px; }
    .error, .success {
        padding: 8px;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 14px;
        animation: shake 0.4s ease, fadeOut 3s forwards;
    }
    .error { color: #ff6666; background: rgba(255,255,255,0.1); }
    .success { color: #66ff66; background: rgba(255,255,255,0.1); }
    @keyframes shake {
        0%{transform:translateX(0);} 20%{transform:translateX(-8px);} 40%{transform:translateX(8px);}
        60%{transform:translateX(-5px);} 80%{transform:translateX(5px);} 100%{transform:translateX(0);}
    }
    @keyframes fadeOut {0%{opacity:1;} 70%{opacity:1;} 100%{opacity:0; visibility:hidden;}}
    @keyframes fadeIn {from{opacity:0; transform:translateY(-20px);} to{opacity:1; transform:translateY(0);}}
    #preview img { margin-top: 10px; border-radius:5px; }
</style>
</head>
<body>
<div id="box">
    <div style="font-size:20px; margin-bottom:10px; color:white;">เพิ่มโพสต์สินค้า</div>

    <?php if($error): ?><div class="error" id="messageBox"><?php echo $error; ?></div><?php endif; ?>
    <?php if($success): ?><div class="success" id="messageBox"><?php echo $success; ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" placeholder="ชื่อสินค้า" required><br>
        <input type="file" name="product_image" accept="image/*" id="fileInput" required><br>
        <textarea name="product_detail" placeholder="รายละเอียดสินค้า" required></textarea><br>
        <button type="submit">บันทึก</button>
    </form>

    <div id="preview">
        <?php if($image_preview): ?>
            <img src="<?php echo htmlspecialchars($image_preview); ?>" width="250">
        <?php endif; ?>
    </div>

    <br><a href="index.php">กลับหน้าหลัก</a>
</div>

<script>
const messageBox = document.getElementById('messageBox');
if (messageBox) setTimeout(() => { messageBox.style.display='none'; }, 3000);

document.getElementById("fileInput").addEventListener("change", function(e){
    const preview = document.getElementById("preview");
    preview.innerHTML = "";
    const file = e.target.files[0];
    if(file){
        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);
        img.width = 250;
        preview.appendChild(img);
    }
});
</script>
</body>
</html>
