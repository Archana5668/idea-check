<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user_id'])) die("unauthorized");

$idea_id = $_POST['idea_id'];
$user_id = $_SESSION['user_id'];

// check existing vote
$check = $conn->prepare("SELECT * FROM idea_votes WHERE idea_id=? AND user_id=?");
$check->bind_param("ii",$idea_id,$user_id);
$check->execute();
$result = $check->get_result();

if($result->num_rows>0){
    $conn->query("DELETE FROM idea_votes WHERE idea_id=$idea_id AND user_id=$user_id");
    echo "unvoted";
} else {
    $conn->query("INSERT INTO idea_votes (idea_id,user_id) VALUES ($idea_id,$user_id)");
    echo "voted";
}
?>
