<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO userss (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Registration successful! Please log in.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('⚠️ Email already exists. Try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register – IdeaCheck</title>
<style>
body { font-family: Poppins, sans-serif; background: linear-gradient(135deg,#6a11cb,#2575fc); color: #fff; text-align: center; padding: 50px; }
form { background: rgba(255,255,255,0.1); padding: 25px; border-radius: 12px; display: inline-block; width: 300px; }
input { width: 90%; padding: 10px; margin: 8px 0; border: none; border-radius: 8px; }
button { background: #ffdd59; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
</style>
</head>
<body>
<h2>📝 Register</h2>
<form method="POST">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php" style="color:#ffdd59;">Login here</a></p>
</body>
</html>
