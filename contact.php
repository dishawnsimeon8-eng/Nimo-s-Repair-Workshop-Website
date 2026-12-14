<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = trim($_POST['address'] ?? '');
    $service = $_POST['service'];
    $message = $_POST['message'];

    $stmt = $conn->prepare(
    "INSERT INTO appointments
    (name, email, phone, address, service, message)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssss",
    $name,
    $email,
    $phone,
    $address,
    $service,
    $message
);

    if ($stmt->execute()) {
        $success = "Appointment booked successfully!";
    } else {
        $success = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php
if (isset($success)) {
    echo "<p>$success</p>";
}
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Contact Us | Nimo's Repair Workshop</title>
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

        <!-- Contact Heading -->
        <section class="contact-heading">

            <h1>Contact Nimo's Repair Workshop</h1>

            <p>
                Need something repaired? We are here to help!
                Complete the appointment request form below
                and tell us how we can assist you.
            </p>

        </section>

        <!-- Contact Information and Form -->
        <section class="contact-container">

            <!-- Contact Information -->
            <div class="contact-info">

                <h2>Get In Touch</h2>

                <p>
                    Whether you need help with a washing machine,
                    television, computer, or other electrical equipment,
                    feel free to contact us.
                </p>

                <div class="contact-details">

                    <h3>Our Services</h3>
                    <p>Washing Machine Repairs</p>
                    <p>Television Repairs</p>
                    <p>Computer and Laptop Repairs</p>
                    <p>Door Repairs</p>
                    <p>General Electrical Repairs</p>

                </div>

                <h3>Customer Service</h3>

                <p>
                    We are committed to providing reliable,
                    affordable, and quality repair services.
                </p>

            </div>

            <!-- Appointment Form -->
            <div class="contact-form">

                <h2>Book an Appointment</h2>

                <p>Please complete the form below.</p>

                <form action="contact.php" method="POST">

                    <label for="name">Full Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="Enter your full name"
                           required>

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email address"
                           required>

                    <label for="phone">Phone Number</label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           placeholder="Enter your phone number"
                           required>
                    
                   <label for="address">Home Address</label>
                           <input type="text"
                             id="address"
                            name="address"
                            placeholder="Enter your home or repair location"
                            required>

                    <label for="service">Service Needed</label>

                    <select id="service" name="service" required>

                        <option value="">Select a Service</option>
                        <option value="washing-machine">Washing Machine Repair</option>
                        <option value="tv">TV Repair</option>
                        <option value="computer">Computer Repair</option>
                        <option value="door">Door Repair</option>
                        <option value="other">Other</option>

                    </select>

                    <label for="message">Describe the Problem</label>

                    <textarea id="message"
                              name="message"
                              rows="5"
                              placeholder="Tell us about the repair you need..."
                              required></textarea>

                    <button type="submit">
                        Submit Appointment Request
                    </button>

                </form>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer>
    <p>&copy; <span id="year"></span> Nimo's Repair Workshop. All Rights Reserved.</p>
</footer>
<script src="js/script.js" defer></script>

</body>
</html>
