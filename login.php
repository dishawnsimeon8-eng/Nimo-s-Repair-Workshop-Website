<!DOCTYPE html>
<html>
<head>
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
            <li><a href="logout.php">Logout</a></li>

        </ul>
    </nav>

<div class="login-container">

 <nav id="topmenu">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="services.php">Our Services</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="login-page">

    <div class="login-container">

        <h2>Login</h2>

        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account?</p>

        <a href="signup.php">Sign Up</a>

    </div>

</div>

</div>
<script src="js/script.js" defer></script>
</body>
</html>