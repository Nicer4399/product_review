<?php
include 'db.php';
session_start();
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// ลบรีวิวที่เกี่ยวข้องก่อน
$conn->query("DELETE FROM reviews WHERE post_id='$id'");

// ลบโพสเฉพาะของตัวเอง
$conn->query("DELETE FROM posts WHERE id='$id' AND user_id='$user_id'");

header("Location: index.php");
?>
