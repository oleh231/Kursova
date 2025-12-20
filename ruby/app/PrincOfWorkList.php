<?php
require_once('BaseList.php');
require_once('PrincOfWork.php');
require_once('DBConnect.php');
class PrincOfWorkList extends BaseList{
	public function add($params){
        $elem=new PrincOfWork($params['id'],$params['name']);
        array_push($this->list, $elem);
    }
    public function getAllFromDatabase(){
        global $conn;
        $sql = "SELECT * FROM princsofwork";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $this->add($row);
        }
        }
    }
}
?>