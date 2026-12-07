<?php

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
(fullname, email, phone, service, message)
VALUES
('$name', '$email', '$phone', '$service', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Appointment booked successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>