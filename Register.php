<?php
// register.php
session_start();
require_once 'db.php'; // provides $conn

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'admin' : 'customer';

    // Validate
    if ($username === '' || mb_strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Duplicate email check
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "An account with that email already exists.";
        }
        $stmt->close();
    }

    // Insert user
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $username, $email, $hash, $role);
        if ($stmt->execute()) {
            // Registration success — alert and redirect back to login.html
            echo "<script>alert('Registration successful! Please login.'); window.location='login.html';</script>";
            exit;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Register - MooVault</title>
  <style>
    body{font-family:Arial, sans-serif;background:#f8f9fa;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
    .box{background:#fff;padding:20px;border-radius:8px;box-shadow:0 4px 10px rgba(0,0,0,.06);width:480px}
    .error{color:#b00020;margin-bottom:10px}
    a{color:#0d98ba}
  </style>
</head>
<body>
  <div class="box">
    <h3>Register</h3>
    <?php if (!empty($errors)): ?>
      <div class="error">
        <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
      </div>
      <div style="margin-bottom:12px"><a href="register.html">Back to register form</a></div>
    <?php endif; ?>
  </div>
</body>
</html>
