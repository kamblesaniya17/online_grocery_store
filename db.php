<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "online_grocery_store";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
  die("Connection failed: " .mysqli_connect_error());
}

?>

