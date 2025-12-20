<?php
$path= $_SERVER['REQUEST_URI'];
if(str_contains($path, 'PrincsOfWork')){ 
    require_once('./PrincsOfWork.php');
} else if(str_contains($path, 'SpheresOfService')){
    require_once('./SpheresOfService.php');
} else if(str_contains($path, 'Properties')){
    require_once('./Properties.php');
} else if(str_contains($path, 'AirDryers')){
    require_once('./AirDryers.php');
} else if(str_contains($path, 'Profile')){
    require_once('./Profile.php');
} else{
    echo "Invalid route";
}
?>