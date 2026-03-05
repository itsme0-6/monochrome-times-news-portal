<?php
session_start(); // This allows the site to remember who is logged in

$host = 'localhost';
$user = 'root'; // Change this on live server
$pass = 'YOUR_LIVE_PASSWORD_HERE'; // Change this on live server
$db   = 'news_portal';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>