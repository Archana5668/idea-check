<?php
session_start();

// Database connection
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "ideacheck";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get POST data
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "❌ Please enter both email and password.";
    } else {
        // Prepare SQL statement
        $stmt = $conn->prepare("SELECT * FROM userss WHERE email = ?");
        if (!$stmt) {
            die("SQL prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verify password (assuming hashed)
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];

                // Redirect to dashboard or homepage
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ Invalid email or password.";
            }
        } else {
            $error = "❌ Invalid email or password.";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login – IdeaCheck</title>
<style>
body { font-family: Poppins, sans-serif; background: linear-gradient(135deg,#6a11cb,#2575fc); color: #fff; text-align: center; padding: 50px; }
form { background: rgba(255,255,255,0.1); padding: 25px; border-radius: 12px; display: inline-block; width: 320px; }
input { width: 90%; padding: 10px; margin: 8px 0; border: none; border-radius: 8px; }
button { background: #ffdd59; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
.error { color: #ff6b6b; margin-bottom: 10px; }
a { color: #ffdd59; text-decoration: none; }
</style>
</head>
<body>

<h2>🔑 Login</h2>

<?php if(!empty($error)) echo "<div class='error'>{$error}</div>"; ?>

<form method="POST" action="">
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>

<p>Don’t have an account? <a href="register.php">Register</a></p>

</body>
</html>
