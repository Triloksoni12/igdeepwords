<?php
// db.php

// Database configuration
$host = 'localhost'; // Change if your database server is not localhost
$dbName = 'iconnectdb'; // Your database name
$user = 'root'; // Your database username
$pass = 'root'; // Your database password
$port = 3306;
// $ssl =  './certs/BaltimoreCyberTrustRoot.crt.pem';
//$ssl =  '/home/site/wwwroot/certs/ForecastHR_key.pem';

// Create a connection
// $con = new mysqli($host, $user, $pass, $dbName,$port,$ssl);
$con = mysqli_init();

// Configure SSL with the CA certificate
// NULL values are used for client certificate and key as they are not required in this case
//mysqli_ssl_set($con, NULL, NULL, NULL, , NULL);

// Establish the connection using SSL
if (!mysqli_real_connect($con, $host, $user, $pass, $dbName, $port)) {
    die("Connection failed: " . mysqli_connect_error());
}
// Check the connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Optional: Set character set to UTF-8
$con->set_charset("utf8");

// Example function to close connection
// function closeConnection($connection) {
//     if ($connection) {
//         $connection->close();
//     }
// }

// You can add any additional functions related to database operations here

?>