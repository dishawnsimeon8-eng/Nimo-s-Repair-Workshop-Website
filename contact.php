<?php
session_start();
 
if (!isset($_SESSION['user_id'])) {
header("Location: login.php");
exit();
}
?>
<?php
echo "Connected successfully!";
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'mysql-319dba0d-dishawnsimeon8-083c.a.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_auyFe6HKhpvYdJR2ljl');
define('DB_NAME', 'demo');
define('DB_PORT', '15584');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME,DB_PORT);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}   
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

$conn = new mysqli("localhost", "root", "", "repairshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$message = $_POST['message'];

$sql = "INSERT INTO appointments
(name,email,phone,service,message)
VALUES (?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss",
    $name,
    $email,
    $phone,
    $service,
    $message
);

if($stmt->execute()){
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<form action="contact.php" method="POST"></form>
<head>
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

                <form action="https://formspree.io/f/moewqorl" method="POST">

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
