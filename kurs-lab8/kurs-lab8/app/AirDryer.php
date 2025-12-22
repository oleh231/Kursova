<?php
require_once('BaseEntity.php');
require_once('DBConnect.php');
class AirDryer extends BaseEntity{
    private $model;
    private $vendorid;
    private $vendorname;
    private $price;
	private $princOfWorkid;
    private $princOfWorkname;
	private $sphereOfServiceid;
    private $sphereOfServicename;
    public function __construct($id,$model,$vendorid,$vendorname,$price,$princOfWorkid,$princOfWorkname,$sphereOfServiceid,$sphereOfServicename){
        $this->id=$id;
        $this->model=$model;
        $this->vendorid=$vendorid;
        $this->vendorname=$vendorname;
        $this->price=$price;
        $this->princOfWorkid=$princOfWorkid;
        $this->princOfWorkname=$princOfWorkname;
        $this->sphereOfServiceid=$sphereOfServiceid;
        $this->sphereOfServicename=$sphereOfServicename;
    }
    public function __destruct(){
        $this->id=null;
        $this->model=null;
        $this->vendorid=null;
        $this->price=null;
        $this->princOfWorkid=null;
		$this->sphereOfServiceid=null;
    }
    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'model'=>$this->model,
                'vendorid'=>$this->vendorid,
                'price'=>$this->price,
                'princOfWorkid'=>$this->princOfWorkid,
                'sphereOfServiceid'=>$this->sphereOfServiceid
                ];
    }
    public function getAirDryersProperties(){
        global $conn; 
        $stmt = $conn->prepare("SELECT airdryerproperties.*, properties.name, properties.units FROM airdryerproperties
        INNER JOIN properties ON properties.id=airdryerproperties.propertyid WHERE airdryerid=?");
        $stmt->bind_param("s", $this->id); 
        $stmt->execute();
        $result = $stmt->get_result();
        $array=[]; 
        if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            array_push($array,$row);
        }
        } 
        return $array;
    }
    public function getAsTableRow(){
        $propArray=$this->getAirDryersProperties();
        $propertiesContent='';
        for($i=0;$i<count($propArray);$i++){
            $propertiesContent.=$propArray[$i]['name'].': '.$propArray[$i]['value'].' '.$propArray[$i]['units'].'</br>';
        }
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'.$this->model.'</td>
                    <td>'.$this->vendorname.'</td>
                    <td>'.$this->princOfWorkname.'</td>
                    <td>'.$this->sphereOfServicename.'</td>
                    <td>'.$this->price.'</td>
                    <td>'.$propertiesContent.'</td>
                    <td>
                        <a class="btn btn-warning" href="./AirDryers.php?action=update&id='.$this->id.'">Редагувати</a>
                        <a class="btn btn-danger" href="./AirDryers.php?action=delete&id='.$this->id.'">Видалити</a>
                    </td>
                </tr>';
    }
}