<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blog_api";

// Create connection
$conn = new PDO("mysql:host={$servername};dbname={$dbname}", $username, $password);

// Check connection
if (! $conn) {
    die("Connection failed: ");
}
