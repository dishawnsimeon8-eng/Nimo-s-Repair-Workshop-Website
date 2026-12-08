<?php
session_start();
 
if (!isset($_SESSION['user_id'])) {
header("Location: login.php");
exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>My Services | Nimo's Repair Workshop</title>
</head>
<body>
    <main>
    <!-- Include the same nav -->
    <nav id="topmenu">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="services.php">Our Services</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="logout.php">Logout</a></li>

        </ul>
        <section class="business">

    <article class="service-card">
        <div class="image-container">
            <img src="istockphoto-2140180959-1024x1024.jpg" alt="Man Fixing a Washing Machine">
            <div class="text-overlay">Washing Machine</div>
        </div>
        <p>I can fix washing machines for $80.</p>
    </article>

    <article class="service-card">
        <div class="image-container">
            <img src="pexels-bulat843-1243575272-37492292.jpg" alt="Fixing a TV">
            <div class="text-overlay">TV Repair</div>
        </div>
        <p>I can fix TVs for $50-$100 depending on the issue.</p>
    </article>

    <article class="service-card">
        <div class="image-container">
            <img src="pexels-cottonbro-4705603.jpg" alt="Fixing a Computer">
            <div class="text-overlay">Computer Repair</div>
        </div>
        <p>Computer repairs starting at $60.</p>
    </article>

    <article class="service-card">
        <div class="image-container">
            <img src="pexels-kseniachernaya-5691511.jpg" alt="Door Repair">
            <div class="text-overlay">Door Repair</div>
        </div>
        <p>Door repairs starting at $40.</p>
    </article>

</section>
    </nav>
    </main>

    <footer>
    <p>&copy; <span id="year"></span> Nimo's Repair Workshop. All Rights Reserved.</p>
</footer>
<script src="js/script.js" defer></script>

</body>
</html>
