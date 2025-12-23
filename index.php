<?php
include 'db.php';
session_start();

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// รับค่าการค้นหา
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// ดึงโพสจากฐานข้อมูล
if ($search) {
    $posts = $conn->query("
        SELECT posts.*, users.name FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.product_name LIKE '%$search%' 
           OR posts.product_detail LIKE '%$search%'
        ORDER BY posts.id DESC
    ");
} else {
    $posts = $conn->query("
        SELECT posts.*, users.name FROM posts
        JOIN users ON posts.user_id = users.id
        ORDER BY posts.id DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เว็บรีวิวสินค้า</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #000000ff;
        margin: 0;
        padding: 0;
    }
    header {
        background-color: #1a1a1aff;
        color: white;
        padding: 15px;
        text-align: center;
    }
    header a {
        color: #ffcc00;
        text-decoration: none;
        margin-left: 10px;
    }
    .container {
        width: 90%;
        max-width: 900px;
        margin: 20px auto;
    }
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .top-bar a {
        text-decoration: none;
        color: white;
        background-color: #2803acff;
        padding: 5px 10px;
        border-radius: 5px;
        transition: 0.3s;
    }
    .top-bar a:hover {
        background-color: #0056b3;
    }
    form.search-form {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
    }
    form.search-form input {
        flex: 1;
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ffffffff;
    }
    form.search-form button {
        padding: 8px 12px;
        border-radius: 5px;
        border: none;
        background-color: #28a745;
        color: white;
        cursor: pointer;
        transition: 0.3s;
    }
    form.search-form button:hover {
        background-color: #218838;
    }
    form.search-form a {
        align-self: center;
        color: #dc3545;
        text-decoration: none;
    }
    .post-card {
        background-color: white;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .post-card img {
        width: 300px;         /* กำหนดความกว้าง */
        height: 300px;        /* กำหนดความสูง */
        object-fit: cover;    /* รูปเต็มกรอบ ตัดส่วนเกิน */
        border-radius: 5px;
        margin: 10px 0;
    }
    .post-actions a {
        text-decoration: none;
        color: #007bff;
        margin-right: 10px;
        transition: 0.3s;
    }
    .post-actions a:hover {
        color: #0056b3;
    }
    .review {
        background-color: #f9f9f9;
        padding: 8px;
        border-radius: 5px;
        margin-left: 20px;
        margin-bottom: 5px;
    }
    .review a {
        color: #dc3545;
        text-decoration: none;
        margin-left: 10px;
    }
</style>
</head>
<body>

<header>
    <h1>เว็บรีวิวสินค้า</h1>
    <p>สวัสดี, <?= $_SESSION['name'] ?> | <a href="logout.php">ออกจากระบบ</a></p>
</header>

<div class="container">
    <div class="top-bar">
        <a href="addpost.php">+ โพสรีวิวสินค้า</a>
    </div>

    <!-- ฟอร์มค้นหา -->
    <form class="search-form" method="GET">
        <input type="text" name="search" placeholder="ค้นหาสินค้า..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">ค้นหา</button>
        <?php if($search): ?>
            <a href="index.php">ล้างการค้นหา</a>
        <?php endif; ?>
    </form>

    <?php if($posts->num_rows == 0): ?>
        <p>ไม่พบโพส</p>
    <?php endif; ?>

    <?php while($row = $posts->fetch_assoc()): ?>
    <div class="post-card">
        <h3><?= $row['product_name'] ?></h3>
        <p>โพสโดย: <?= $row['name'] ?></p>
        <?php if($row['product_image'] && file_exists('uploads/' . $row['product_image'])): ?>
            <img src="uploads/<?= $row['product_image'] ?>" alt="<?= $row['product_name'] ?>">
        <?php endif; ?>
        <p><?= $row['product_detail'] ?></p>

        <div class="post-actions">
            <a href="add_review.php?post_id=<?= $row['id'] ?>">รีวิวสินค้า</a>
            <?php if($row['user_id'] == $_SESSION['user_id']): ?>
                <a href="delete_post.php?id=<?= $row['id'] ?>">ลบโพส</a>
            <?php endif; ?>
        </div>

        <h4>รีวิวทั้งหมด:</h4>
        <?php
            $reviews = $conn->query("SELECT reviews.*, users.name FROM reviews 
                                     JOIN users ON reviews.user_id = users.id 
                                     WHERE post_id=" . $row['id']);
            while($r = $reviews->fetch_assoc()):
        ?>
            <div class="review">
                <b><?= $r['name'] ?>:</b> <?= $r['review_text'] ?> (<?= $r['score'] ?>/10)
                <?php if($r['user_id'] == $_SESSION['user_id']): ?>
                    <a href="delete_review.php?id=<?= $r['id'] ?>">ลบ</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>
