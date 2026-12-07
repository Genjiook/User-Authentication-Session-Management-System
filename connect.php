<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "info";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    die("<p> Connection failed:" . $conn->connect_error . "</p>");
}
