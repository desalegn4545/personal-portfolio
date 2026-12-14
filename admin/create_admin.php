
<?php

session_start();
require_once "../config/database.php";

$adminCount = (int) $conn->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($adminCount > 0) {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($username === "" || strlen($username) > 100) {
        $error = "Enter a valid username.";
    } elseif (strlen($password) < 10) {
        $error = "Password must be at least 10 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (:username, :password)");
        $stmt->execute([
            ":username" => $username,
            ":password" => password_hash($password, PASSWORD_DEFAULT)
        ]);

        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="login-container">
    <h2>Create Admin Account</h2>
    <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" maxlength="100" placeholder="Username" required>
        <input type="password" name="password" minlength="10" placeholder="Password" required>
        <input type="password" name="confirm_password" minlength="10" placeholder="Confirm Password" required>
        <button type="submit">Create Account</button>
    </form>
</div>
</body>
</html>
