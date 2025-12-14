<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "imenikdb";

// Pravljenje konekcije
$conn = new mysqli($servername, $username, $password,$db_name);

// Provera konekcije
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>