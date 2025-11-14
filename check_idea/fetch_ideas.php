<?php
include 'db.php';

$query = "SELECT * FROM ideas";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    // Count votes
    $votes = $conn->query("SELECT COUNT(*) as total FROM idea_votes WHERE idea_id=".$row['idea_id'])->fetch_assoc()['total'];

    // Fetch comments
    $comments = [];
    $comment_query = $conn->query("SELECT * FROM idea_comments WHERE idea_id=".$row['idea_id']." ORDER BY created_at DESC");
    while ($c = $comment_query->fetch_assoc()) {
        $comments[] = $c;
    }

    $row['votes'] = $votes;
    $row['comments'] = $comments;
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
