
<?php

define('DB_SERVER', 'mysql-319dba0d-dishawnsimeon8-083c.a.aivencloud.com');
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', 'defaultdb');
define('DB_PORT', 15584);

if (DB_PASSWORD === false || DB_PASSWORD === '') {
    die("Database password is missing. Check Render Environment.");
}

$conn = new mysqli(
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    DB_PORT
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
