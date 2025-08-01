<?php

$host = "localhost";
$dbname = "crudusuarios1";
$username = "crudusuarios1";
$password = "@232884Ricardo";
$charset = "utf8";
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
try {
    $conn = new PDO($dsn, $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>