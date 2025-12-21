<?php
$servername = "localhost";
$username = "OlKu";
$password = "passwordoleh";
$database ='db_airdryers';
$conn = new mysqli($servername, $username, $password,$database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>