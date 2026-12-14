
<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || strlen($password) < 10) {
        $message = "Enter a username and a password of at least 10 characters.";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO admins (username, password_hash)
                 VALUES (?, ?)"
            );

            $stmt->execute([$username, $hash]);

            $message = "Admin account created successfully. Delete this setup file now.";

        } catch (PDOException $e) {
            $message = "Could not create account. The username may already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin</title>
</head>
<body>

<h2>Create Administrator Account</h2>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password (minimum 10 characters)</label><br>
    <input type="password" name="password" required minlength="10"><br><br>

    <button type="submit">Create Admin</button>
</form>

</body>
</html>
