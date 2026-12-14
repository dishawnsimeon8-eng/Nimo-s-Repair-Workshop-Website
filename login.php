
<?php
session_start();
require_once __DIR__ . '/config.php';

$error = '';

$success = $_SESSION['registration_success'] ?? '';
unset($_SESSION['registration_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        $stmt = $conn->prepare(
            "SELECT user_id, username, password
             FROM users
             WHERE username = ?"
        );

        if (!$stmt) {
            $error = 'Something went wrong. Please try again.';
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];

                $stmt->close();

                header("Location: index.php");
                exit();
            } else {
                $error = 'Incorrect username or password.';
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav id="topmenu">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="services.php">Our Services</a></li>
        <li><a href="contact.php">Contact Us</a></li>
    </ul>
</nav>

<div class="login-container">
    <h2>Login</h2>

    <?php if ($success !== ''): ?>
        <p class="success">
            <?php echo htmlspecialchars($success); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="login.php">
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit" id="loginButton">Login</button>
    </form>

    <p>Don't have an account?</p>
    <a href="signup.php">Sign Up</a>
</div>

<script src="js/script.js" defer></script>

</body>
</html>
