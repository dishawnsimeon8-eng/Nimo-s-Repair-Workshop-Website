<?php
include 'config.php';

$username = $_POST['username'];

$password = password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "INSERT INTO users (username, password)
     VALUES (?, ?)"
);

$stmt->bind_param("ss", $username, $password);

if($stmt->execute()){
    header("Location: login.php");
} else {
    echo "Username already exists.";
}
?>
<div class="register-container">
    <form action="register.php" method="POST">
        <h2>Create Account</h2>

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>

        <p>Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>