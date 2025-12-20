<?php
require_once('BaseList.php');
require_once('AirDryer.php');
require_once('DBConnect.php');
class AirDryerList extends BaseList{
	public function add($params){
        $elem=new AirDryer($params['id'],$params['model'],$params['vendor'],$params['price'],$params['princofworkid'],$params['princofworkname'],$params['sphereofserviceid'],$params['sphereofservicename']);
        array_push($this->list, $elem);
    }
    public function getAllFromDatabase(){
        global $conn;
        $sql = "SELECT airdryers.*, princsofwork.name princofworkname, spheresofservice.name sphereofservicename FROM airdryers
        INNER JOIN princsofwork ON princsofwork.id=airdryers.princofworkid 
        INNER JOIN spheresofservice ON spheresofservice.id=airdryers.sphereofserviceid 
        ORDER BY airdryers.id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $this->add($row);
        }
        }
    }
}
?>