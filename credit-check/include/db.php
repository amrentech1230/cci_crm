<?php
$servername = "localhost";
$username = "u110648359_credit_table";
$password = "pN63aqKw?6L";
$dbname = "u110648359_credit_table";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
