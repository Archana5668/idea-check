<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
<title>IdeaCheck Feed</title>
<style>
.idea-card { background: #fff; color:#333; padding:15px; margin-bottom:15px; border-radius:8px; }
button { cursor:pointer; }
.comment-form input { width:70%; padding:5px; }
</style>
</head>
<body>
<h1>💡 IdeaCheck Feed</h1>
<a href="submit_idea_form.php">Share Your Idea</a><hr>

<div id="feed">
<?php
$sql = "SELECT ideas.*, users.username,
       (SELECT COUNT(*) FROM idea_votes WHERE idea_votes.idea_id=ideas.idea_id) AS upvotes
       FROM ideas JOIN userss ON ideas.user_id=users.user_id
       ORDER BY ideas.created_at DESC";
$result = $conn->query($sql);

while($row=$result->fetch_assoc()){
    echo "<div class='idea-card' id='idea-".$row['idea_id']."'>";
    echo "<h3>".htmlspecialchars($row['title'])."</h3>";
    echo "<p>".htmlspecialchars($row['description'])."</p>";
    echo "<p>By: ".$row['username']." | 👍 <span class='vote-count'>".$row['upvotes']."</span></p>";
    echo "<button class='vote-btn' data-id='".$row['idea_id']."'>Upvote</button>";

    // Comment form
    echo "<form class='comment-form' data-id='".$row['idea_id']."'>
            <input type='text' name='comment' placeholder='Add a comment...' required>
            <button type='submit'>Post</button>
          </form>";

    // Display comments
    $csql = $conn->query("SELECT c.comment,u.username FROM idea_comments c JOIN users u ON c.user_id=u.user_id WHERE c.idea_id=".$row['idea_id']." ORDER BY c.created_at ASC");
    while($c=$csql->fetch_assoc()){
        echo "<p><b>".$c['username']."</b>: ".htmlspecialchars($c['comment'])."</p>";
    }

    echo "</div>";
}
?>
</div>

<script>
// Voting
document.querySelectorAll('.vote-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        let idea_id = btn.dataset.id;
        fetch('vote.php',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'idea_id='+idea_id
        })
        .then(res=>res.text())
        .then(data=>{
            let card = document.getElementById('idea-'+idea_id);
            let count = card.querySelector('.vote-count');
            let c = parseInt(count.innerText);
            count.innerText = (data==='voted')?c+1:c-1;
        });
    });
});

// Commenting
document.querySelectorAll('.comment-form').forEach(form=>{
    form.addEventListener('submit', e=>{
        e.preventDefault();
        let idea_id = form.dataset.id;
        let comment = form.querySelector('input[name=comment]').value;

        fetch('comment.php',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'idea_id='+idea_id+'&comment='+encodeURIComponent(comment)
        })
        .then(res=>res.text())
        .then(data=>{
            if(data==='commented'){
                let p = document.createElement('p');
                p.innerHTML = "<b>You</b>: "+comment;
                form.parentElement.appendChild(p);
                form.querySelector('input[name=comment]').value='';
            }
        });
    });
});
</script>
</body>
</html>
