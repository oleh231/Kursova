<?php
require_once('BaseEntity.php');
require_once('DBConnect.php');
class AirDryer extends BaseEntity{
    private $model;
    private $vendor;
    private $price;
	private $princOfWorkid;
    private $princOfWorkname;
	private $sphereOfServiceid;
    private $sphereOfServicename;
    public function __construct($id,$model,$vendor,$price,$princOfWorkid,$princOfWorkname,$sphereOfServiceid,$sphereOfServicename){
        $this->id=$id;
        $this->model=$model;
        $this->vendor=$vendor;
        $this->price=$price;
        $this->princOfWorkid=$princOfWorkid;
        $this->princOfWorkname=$princOfWorkname;
        $this->sphereOfServiceid=$sphereOfServiceid;
        $this->sphereOfServicename=$sphereOfServicename;
    }
    public function display(){
        echo $this->id.". ".$this->vendor." ".$this->model."</br>";
        echo "Принцип роботи: <i>".$this->princOfWorkid."</i></br>";
		echo "Сфера обслуговування: <i>".$this->sphereOfServiceid."</i></br>";
        echo "Ціна: <b>".$this->price."</b> грн</br>";
    }
    public function update($model,$vendor,$price,$princOfWorkid,$sphereOfServiceid){
        $this->model=$model;
        $this->vendor=$vendor;
        $this->price=$price;
        $this->princOfWorkid=$princOfWorkid;
        $this->sphereOfServiceid=$sphereOfServiceid;
    }
    public function __destruct(){
        $this->id=null;
        $this->model=null;
        $this->vendor=null;
        $this->price=null;
        $this->princOfWorkid=null;
		$this->sphereOfServiceid=null;
    }
    public function getAsJSON(){
        return '{
            "id": "'.$this->id.'",
            "model": "'.$this->model.'",
            "vendor": "'.$this->vendor.'",
            "price": "'.$this->price.'",
            "princofworkid": "'.$this->princOfWorkid.'",
            "princofworkname": "'.$this->princOfWorkname.'",
            "sphereofserviceid": "'.$this->sphereOfServiceid.'",
            "sphereofservicename": "'.$this->sphereOfServicename.'",
            "properties":'.json_encode($this->getAirDryersProperties()).'
        }';
    }
    public function getAsXML(){
        return '<airdryer>
                    <id>'.$this->id.'</id>
                    <model>'.$this->model.'</model>
                    <vendor>'.$this->vendor.'</vendor>
                    <price>'.$this->price.'</price>
                    <princofwork>'.$this->princOfWorkid.'</princofwork>
                    <sphereofservice>'.$this->sphereOfServiceid.'</sphereofservice>
                </airdryer>';
    }
    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'model'=>$this->model,
                'vendor'=>$this->vendor,
                'price'=>$this->price,
                'princOfWorkid'=>$this->princOfWorkid,
                'sphereOfServiceid'=>$this->sphereOfServiceid
                ];
    }
    public function getAirDryersProperties(){//отримати властивості airdryer 
        global $conn; //conn це об'єкт з'єднання з MySQL
        $stmt = $conn->prepare("SELECT airdryerproperties.*, properties.name, properties.units FROM airdryerproperties
        INNER JOIN properties ON properties.id=airdryerproperties.propertyid WHERE airdryerid=?");//підготовлений sql запит, ? це плейсхолдер, місце куди підставиться значення пізніше
        $stmt->bind_param("s", $this->id); //підставляє значення замість ?(s - це означає string). захищає від sql ін'єкцій(База даних починає виконувати не те, що задумав програміст, а те, що підсунув користувач.)
        $stmt->execute();//Виконує SQL-запит на сервері MySQL
        $result = $stmt->get_result();//отримує результат запиту у вигляді об’єкта, З ним можна працювати як з таблицею результатів
        $array=[]; //Створюється порожній масив, У нього будуть складатися рядки з БД
        if ($result->num_rows > 0) {//перевіряє чи є хоч один рядок у результаті запиту
        while($row = $result->fetch_assoc()) { // Цикл проходить по кожному рядку результату, fetch_assoc - повертає рядок як асоціативний масив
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
                    <td>'.$this->vendor.'</td>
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
    public function getAsIndexedArray(){
        return [$this->model,$this->vendor,$this->price,$this->princOfWorkid,$this->sphereOfServiceid];
    }
}