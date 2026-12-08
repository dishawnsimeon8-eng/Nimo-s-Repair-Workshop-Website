   <?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'mysql-319dba0d-dishawnsimeon8-083c.a.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_auyFe6HKhpvYdJR2ljl');
define('DB_NAME', 'defaultdb');
define('DB_PORT', '15584');
 
$conn = new mysqli(
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    DB_PORT
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>