<?php
$host = 'db';
$dbname = 'contact_db';
$username = 'contact_user';
$password = 'securepass123';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>