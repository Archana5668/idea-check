

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IdeaCheck – Upvote & Comment System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* --- Same CSS from previous version --- */
body { font-family: 'Poppins', sans-serif; background: #f4f6f8; margin: 0; padding: 30px; }
.idea-card { background: #fff; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 30px; transition: transform 0.2s; }
.idea-card:hover { transform: translateY(-3px); }
.idea-header { display: flex; justify-content: space-between; align-items: center; }
.upvote-btn { background: #e9ecef; border: none; padding: 8px 15px; border-radius: 25px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; }
.upvote-btn.active { background: #007bff; color: #fff; }
.comment { background: #f9fafb; border-radius: 10px; padding: 10px 15px; margin-bottom: 10px; }
.add-comment { display: flex; gap: 10px; margin-top: 15px; }
.add-comment input { flex: 1; padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc; }
.add-comment button { background: #007bff; border: none; color: #fff; border-radius: 8px; padding: 8px 15px; cursor: pointer; }
</style>
</head>
<body>

<!-- *********** -->
 <div style="text-align:right; margin-bottom:10px;">
  <span>👤 <?php echo $_SESSION['username']; ?></span> |
  <a href="logout.php" style="color:#ffdd59; text-decoration:none;">Logout</a>
</div>


<div id="idea-list"></div>

<script>
async function loadIdeas() {
  const res = await fetch('fetch_ideas.php');
  const ideas = await res.json();

  const container = document.getElementById('idea-list');
  container.innerHTML = '';

  ideas.forEach(idea => {
    const commentsHTML = idea.comments.map(c => 
      `<div class='comment'><strong>User:</strong> ${c.comment_text}</div>`
    ).join('');

    container.innerHTML += `
      <div class="idea-card" id="idea-${idea.idea_id}">
        <div class="idea-header">
          <div class="idea-title">${idea.title}</div>
          <button class="upvote-btn" onclick="toggleVote(${idea.idea_id}, this)">
            👍 <span>${idea.votes}</span>
          </button>
        </div>
        <p>${idea.description}</p>
        <div class="comments">${commentsHTML}</div>
        <div class="add-comment">
          <input type="text" id="comment-input-${idea.idea_id}" placeholder="Add a comment...">
          <button onclick="addComment(${idea.idea_id})">Post</button>
        </div>
      </div>`;
  });
}

async function toggleVote(idea_id, btn) {
  const res = await fetch('vote.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'idea_id=' + idea_id
  });
  const result = await res.text();
  const span = btn.querySelector('span');
  let count = parseInt(span.textContent);

  if (result === 'voted') {
    count++;
    btn.classList.add('active');
  } else {
    count--;
    btn.classList.remove('active');
  }
  span.textContent = count;
}

async function addComment(idea_id) {
  const input = document.getElementById(`comment-input-${idea_id}`);
  const text = input.value.trim();
  if (!text) return;

  await fetch('comment.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `idea_id=${idea_id}&comment=${encodeURIComponent(text)}`
  });

  input.value = '';
  loadIdeas();
}

loadIdeas();
</script>
</body>
</html>
