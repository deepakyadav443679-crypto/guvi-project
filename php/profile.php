<?php
session_start(); // Session शुरू

// अगर user login नहीं है → login.html पर redirect
if (!isset($_SESSION['user_email'])) {
    header("Location: ../login.html");
    exit;
}

// Session से email ले लो
$email = $_SESSION['user_email'];
?>
<!doctype html>
<html>
<head>
  <title>Profile - Guvi Project</title>
</head>
<body>
  <h2>Welcome, <?php echo htmlspecialchars($email); ?> 🎉</h2>

  <!-- Logout button -->
  <form method="post" action="logout.php">
    <button type="submit">Logout</button>
  </form>
</body>
</html>
