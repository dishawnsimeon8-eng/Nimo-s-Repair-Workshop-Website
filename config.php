   <?php
echo "Connected successfully!";
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'mysql-319dba0d-dishawnsimeon8-083c.a.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_auyFe6HKhpvYdJR2ljl');
define('DB_NAME', 'defaultdb');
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



?>
</body>
</html>