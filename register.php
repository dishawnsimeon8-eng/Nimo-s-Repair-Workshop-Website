
<?php
require_once 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $plainPassword = $_POST['password'] ?? '';

    if ($username === '' || $plainPassword === '') {

        $error = "Please fill in all fields.";

    } else {

        $password = password_hash($plainPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (username, password)
             VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {

            $stmt->close();

            header("Location: login.php");
            exit();

        } else {

            if ($stmt->errno == 1062) {
                $error = "Username already exists.";
            } else {
                $error = "Registration failed. Please try again.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="register-container">

    <form action="register.php" method="POST">

        <h2>Create Account</h2>

        <?php if (!empty($error)): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit">Register</button>

        <p>Already have an account?
            <a href="login.php">Login</a>
        </p>

    </form>

</div>

</body>
</html>
