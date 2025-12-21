<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once('./app/AirDryerList.php');
require_once('./app/PropertyList.php');
require_once('./app/SphereOfServiceList.php');
require_once('./app/PrincOfWorkList.php');
$servername = "localhost";
$username = "OlKu";
$password = "passwordoleh";
$database ='db_airdryers';
$a=new PrincOfWorkList();
$conn = new mysqli($servername, $username, $password,$database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM princsofwork";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $a->add($row);
  }
  $a->display();
} else {
  echo "0 results";
}
$conn->close();
?>