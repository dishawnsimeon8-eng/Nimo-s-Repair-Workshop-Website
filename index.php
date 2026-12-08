 <?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Nimo's Repair Workshop | Reliable Repair Services</title>
</head>

<body>

    <!-- Navigation Menu -->
    <nav id="topmenu">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="services.php">Our Services</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="logout.php">Logout</a></li>

        </ul>
    </nav>

    <!-- Main Content -->
    <main>

        <!-- Welcome Section -->
        <section class="hero">

            <h1>Welcome to Nimo's Repair Workshop</h1>

            <p>
                Your trusted destination for dependable, affordable,
                and professional repair services.
                We are committed to providing quality workmanship
                and reliable solutions for your home and electronic devices.
            </p>

            <img id="repairImage"
             src="pexels-kordanalev-274126666-13600871.jpg"
             alt="Nimo's Repair Workshop"
             width="300">

            <!-- Services Section -->
            <h2>Our Repair Services</h2>

            <p>
                We provide a range of repair and maintenance services
                designed to keep your household equipment and
                electronic devices working properly.
            </p>

            <ul>
                <li>Washing Machine Repairs - Starting at $80</li>
                <li>Television Repairs - $50 to $100, depending on the issue</li>
                <li>Computer and Laptop Repairs</li>
                <li>Door Repairs and Maintenance</li>
                <li>General Electronic Repairs and Other Services</li>
            </ul>

            <!-- Contact Section -->
            <h2>Why Choose Nimo's Repair Workshop?</h2>

            <p>
                We believe in quality service, customer satisfaction,
                affordable pricing, and dependable repairs.
                Your satisfaction is our priority.
            </p>

            <a href="contact.html" class="button">
                Contact Us Today
            </a>

        </section>

    </main>

    <!-- Footer -->
    <footer>
    <p>&copy; <span id="year"></span> Nimo's Repair Workshop. All Rights Reserved.</p>
</footer>
<script src="js/script.js" defer></script>


</body>
</html>
