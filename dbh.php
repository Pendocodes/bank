<?php 

$host = 'localhost';
$username = 'root';
$password = null;
$database = 'bankregistration';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    echo "Error: Database connection problem";
}