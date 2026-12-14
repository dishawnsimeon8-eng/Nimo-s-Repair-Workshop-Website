<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav id="topmenu">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="services.php">Our Services</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <div class="signup-container">

        <h2>Create Account</h2>

        <form action="register.php" method="POST">

            <input type="text"
                   name="username"
                   placeholder="Choose Username"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Choose Password"
                   required>

            <button type="submit">Sign Up</button>

        </form>

        <p>Already have an account?</p>
        <a href="login.php">Login Here</a>

    </div>

</body>
</html>