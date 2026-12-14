<?php
session_start();
require_once __DIR__ . '/config.php';

$error = '';
$success = '';

$countResult = $conn->query("SELECT COUNT(*) AS total FROM admins");
$adminCount = $countResult->fetch_assoc()['total'];

if ($adminCount > 0) {
    die("An admin account already exists. Setup is closed.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($password) < 12) {
        $error = "Enter a username and a password of at least 12 characters.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO admins (username, password) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $username, $hash);

        if ($stmt->execute()) {
            $success = "Admin account created. Delete admin_setup.php now, then log in.";
        } else {
            $error = "Could not create the admin account.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin Account</title>
</head>
<body>
    <h2>Create Your Admin Account</h2>

    <?php if ($error): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p><?php echo htmlspecialchars($success); ?></p>
    <?php else: ?>
        <form method="POST">
            <input name="username" placeholder="Admin username" required>
            <input type="password" name="password"
                   placeholder="Password (12+ characters)" required>
            <button type="submit">Create Admin</button>
        </form>
    <?php endif; ?>
</body>
</html>
