<?php
session_start();
include 'config.php';

$conn = new mysqli(
    "mysql-319dba0d-dishawnsimeon8-083c.a.aivencloud.com",
    "avnadmin",
    "AVNS_auyFe6HKhpvYdJR2ljl",
    "defaultdb",
    15584
);

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare(
    "SELECT user_id, password FROM users WHERE username=?"
);

$stmt->bind_param("s",$username);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){

    if(password_verify($password,$row['password'])){

        $_SESSION['user_id'] = $row['user_id'];

        header("Location: index.php");
        exit();

    } else {
        echo "Invalid password";
    }

} else {
    echo "User not found";
}
if ($row && password_verify($password, $row['password'])) {

    $_SESSION['user_id'] = $row['user_id'];

    header("Location: index.php");
    exit();

} else {

    echo "Invalid username or password.";

}
?>
