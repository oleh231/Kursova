<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once('./app/AirDryerList.php');
require_once('./app/PropertyList.php');
require_once('./app/SphereOfServiceList.php');
require_once('./app/PrincOfWorkList.php');
$c=new AirDryerList();
$c->readFromCSV('data\AirDryers1.csv');
$c->display();
$c->update(
	[
		'id'=>'2',
		'model'=>'2E-ID750-50L',
		'vendor'=>'2E',
		'price'=>'20999',
		'princofwork'=>'Компресорні',
		'sphereofservice'=>'Промисловий',
		'properties'=>'{"Потужність": "750 Вт", "Площа обслуговування": "140 м<sup>2</sup>", "Вологовидалення": "50 л/добу", "Об’єм бака ": "7 л", "Рівень шуму": "56 дБ"}'
	]
);
$c->writeToCSV('data\AirDryers1.csv');
$c->display();
/* $c->delete(1);
$c->display(); */
?>