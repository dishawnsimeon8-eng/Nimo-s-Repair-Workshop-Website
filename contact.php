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
