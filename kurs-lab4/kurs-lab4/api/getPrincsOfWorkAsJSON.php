<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
require_once('../app/PrincOfWorkList.php');
$a=new PrincOfWorkList();
$a->readFromCSV('../data/PrincsOfWork.csv');
echo $a->getAsJSON();
?>