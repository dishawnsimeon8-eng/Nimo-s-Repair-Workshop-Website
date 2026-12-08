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

    <link rel="stylesheet" href="style.css">

    <title>About Us | Nimo's Repair Workshop</title>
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

    <main>

        <!-- About Section -->
        <section class="about-section">

            <h1>About Nimo's Repair Workshop</h1>

            <div class="about-container">

                <div class="about-image">
                    <img src="pexels-kordanalev-274126666-13600871.jpg"
                         alt="Nimo's Repair Workshop">
                </div>

                <div class="about-text">

                    <h2>Meet the Owner</h2>

                    <p>
                        Hello! My name is Nimrod, and I am the owner
                        of Nimo's Repair Workshop. I am 36 years old
                        and currently work at Hubbard's, while
                        operating my repair business as a side venture.
                    </p>

                    <p>
                        I graduated from SJCSS and TAMCC and have
                        developed a strong background in electrical
                        work through years of experience and practical
                        knowledge.
                    </p>

                    <p>
                        I enjoy repairing electrical appliances and
                        electronic devices, including washing machines,
                        televisions, computers, and other household
                        equipment.
                    </p>

                    <p>
                        I created this website to make it easier for
                        customers to learn about my services, view
                        available repairs, and get in touch with me.So I 
                        You Hope Enjoy it!
                    </p>

                </div>

            </div>

        </section>

        <!-- Why Choose Us -->
        <section class="why-choose">

            <h2>Why Choose Nimo's Repair Workshop?</h2>

            <div class="about-cards">

                <article class="about-card">
                    <h3>Experience</h3>
                    <p>
                        Practical experience in electrical work
                        and equipment repairs.
                    </p>
                </article>

                <article class="about-card">
                    <h3>Affordable Prices</h3>
                    <p>
                        Reliable repair services at reasonable
                        and competitive prices.
                    </p>
                </article>

                <article class="about-card">
                    <h3>Customer Satisfaction</h3>
                    <p>
                        Committed to providing helpful service
                        and quality workmanship.
                    </p>
                </article>

            </div>

        </section>

        <!-- Contact Call to Action -->
        <section class="about-contact">

            <h2>Need Something Repaired?</h2>

            <p>
                Get in touch today to find out how I can help
                with your repair needs.
            </p>

            <a href="contact.html" class="button">
                Contact Me Today
            </a>

        </section>

    </main>

    <footer>
    <p>&copy; <span id="year"></span> Nimo's Repair Workshop. All Rights Reserved.</p>
</footer>
<script src="js/script.js" defer></script>

</body>
</html>