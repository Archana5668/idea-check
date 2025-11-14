<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user_id'])) die("unauthorized");

$idea_id = $_POST['idea_id'];
$comment = trim($_POST['comment']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO idea_comments (idea_id,user_id,comment) VALUES (?,?,?)");
$stmt->bind_param("iis",$idea_id,$user_id,$comment);
$stmt->execute();
$stmt->close();
echo "commented";
?>
