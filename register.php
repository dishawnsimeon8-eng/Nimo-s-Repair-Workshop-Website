
<?php
session_start();
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $plainPassword = $_POST['password'] ?? '';

    if ($username === '' || $plainPassword === '') {
        $error = 'Please fill in all fields.';
    } elseif (strlen($plainPassword) < 8) {
        $error = 'Your password must be at least 8 characters.';
    } else {
        // Check whether the username already exists
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'That username already exists.';
        } else {
            $stmt->close();

            // Securely hash the password
            $hashedPassword = password_hash(
                $plainPassword,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );

            $stmt->bind_param(
                "ss",
                $username,
                $hashedPassword
            );

            if ($stmt->execute()) {
                $stmt->close();

                $_SESSION['registration_success'] =
                    'Your account was created. Please log in.';

                header("Location: login.php");
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav id="topmenu">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<div class="signup-container">
    <h2>Create Account</h2>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <input
            type="text"
            name="username"
            placeholder="Choose Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Choose Password"
            required
        >

        <button type="submit">Sign Up</button>
    </form>

    <p>Already have an account?</p>
    <a href="login.php">Login Here</a>
</div>

</body>
</html>
