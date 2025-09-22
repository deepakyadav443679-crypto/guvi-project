<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); // Session शुरू करना जरूरी है

include "db.php";

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        die("⚠️ All fields are required!");
    }

    // Prepare statement
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        die("❌ User not found!");
    } else {
        $stmt->bind_result($password_hash);
        $stmt->fetch();

        if (password_verify($password, $password_hash)) {
            // ✅ Save session
            session_regenerate_id(true);
            $_SESSION['user_email'] = $email;

            // ✅ Redirect to profile page
            header("Location: profile.php");
            exit;
        } else {
            die("❌ Incorrect password!");
        }
    }

    $stmt->close();
    $conn->close();
}
?>
