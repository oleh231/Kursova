<?php
require_once('BaseList.php');
require_once('AirDryer.php');
require_once('DBConnect.php');
class AirDryerList extends BaseList{
	public function add($params){
        $elem=new AirDryer($params['id'],$params['model'],$params['vendor'],$params['price'],$params['princofworkid'],$params['princofworkname'],$params['sphereofserviceid'],$params['sphereofservicename']);
        array_push($this->list, $elem);
    }
    public function update($params){
        for ($i=0;$i<count($this->list);$i++){
            if($this->list[$i]->getId()==$params['id']){
                $this->list[$i]->update($params['model'],$params['vendor'],$params['price'],$params['princOfWorkid'],$params['sphereOfServiceid']);
                break;
            }
        }
    }
    public function getAsJSON(){
        $content='{
    "airDryers": [';
        for ($i=0;$i<count($this->list);$i++){
            $content.=$this->list[$i]->getAsJSON().",";
        }
        $content = substr($content, 0, -1);
        $content.='    ]
        }';
        return $content;
    }
    public function getAsXML(){
        $content='<airdryers>
        ';
        for ($i=0;$i<count($this->list);$i++){
            $content.=$this->list[$i]->getAsXML();
        }
        $content.='</airdryers>';
        return $content;
    }
	public function readFromCSV($filePath){
        $fp = fopen($filePath, 'r');
        if ($fp === false) {
            die('Error: Cannot open the CSV file.');
        }
        while (($row = fgetcsv($fp,10000,",","`","\\")) !== false) {
            $this->add(['model'=>$row[0], 'vendor'=>$row[1],'price'=>$row[2],'princOfWorkid'=>$row[3],'sphereOfServiceid'=>$row[4]]);
        }
        fclose($fp);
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
    public function getAllFromDatabaseById($id){
        global $conn;
        $stmt = $conn->prepare("SELECT airdryers.*, princsofwork.name princofworkname, spheresofservice.name sphereofservicename FROM airdryers
        INNER JOIN princsofwork ON princsofwork.id=airdryers.princofworkid 
        INNER JOIN spheresofservice ON spheresofservice.id=airdryers.sphereofserviceid WHERE id=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            return $row;
        }
        } else{
            return null;
        }
    }
    public function addAirDryerProperty($airdryerid,$propertyid,$value){
        global $conn;
        $stmt = $conn->prepare("INSERT INTO  airdryerproperties  VALUES (DEFAULT, ?,?,?)");
        $stmt->bind_param("sss", $airdryerid,$propertyid, $value);
        $stmt->execute();
        return $conn->insert_id;
    }
    public function updateAirDryerProperty($airdryerid,$propertyid,$value){
        global $conn;
        $stmt = $conn->prepare("UPDATE `airdryerproperties` SET `value`=? WHERE `airdryerid`=? and `propertyid`=?;");
        $stmt->bind_param("sss", $value,$airdryerid,$propertyid);
        $stmt->execute();
    }
    public function insertIntoDatabase($params){
        global $conn;
        $stmtCheck = $conn->prepare("SELECT id FROM airdryers WHERE `vendor` = ? AND `model` = ?");
        $stmtCheck->bind_param("ss", $params['vendor'], $params['model']);
        $stmtCheck->execute();
        if ($stmtCheck->get_result()->num_rows > 0) {
            return false;
        }
        $stmt = $conn->prepare("INSERT INTO airdryers VALUES (DEFAULT, ?,?,?,?,?)");
        $stmt->bind_param("ssdss", $params['vendor'],$params['model'],$params['price'],$params['princofworkid'],$params['sphereofserviceid']);
        $stmt->execute();
        return $conn->insert_id;
    }
    public function updateDatabaseById($params){
        global $conn;
        $stmtCheck = $conn->prepare("SELECT id FROM airdryers WHERE vendor = ? AND model = ? AND id != ?");
        $stmtCheck->bind_param("sss", $params['vendor'], $params['model'], $params['id']);
        $stmtCheck->execute();
        if ($stmtCheck->get_result()->num_rows > 0) return false;
        $stmt = $conn->prepare("UPDATE `airdryers` SET `vendor`=?, `model`=?,`price`=?, `princofworkid`=?, `sphereofserviceid`=? WHERE `id`=?;");
        $stmt->bind_param("ssdsss", $params['vendor'],$params['model'],$params['price'],$params['princofworkid'],$params['sphereofserviceid'],$params['id']);
        $stmt->execute();
        return true;
    }
    public function deleteFromDatabaseById($id){
        global $conn;
        $stmt = $conn->prepare("DELETE FROM airdryers WHERE id=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    }
    public function getAirDryerPropertiesById($id){
        for ($i=0;$i<count($this->list);$i++){
            if($this->list[$i]->getId()==$id){
                return $this->list[$i]->getAirDryersProperties();
            }
        }
    }
    public function getAllFromDatabaseBySearchCriteria($search){
        global $conn;
        $stmt = $conn->prepare("SELECT airdryers.*, princsofwork.name princofworkname, spheresofservice.name sphereofservicename FROM airdryers
        INNER JOIN princsofwork ON princsofwork.id=airdryers.princofworkid
        INNER JOIN spheresofservice ON spheresofservice.id=airdryers.sphereofserviceid WHERE airdryers.vendor LIKE ? OR airdryers.model LIKE ? OR princsofwork.name LIKE ? OR spheresofservice.name LIKE ?
        ORDER BY airdryers.id");
        $stmt->bind_param("ssss", $search,$search,$search,$search);
        $search="%".$search."%";
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $this->add($row);
        }
        }
    }
}
?>