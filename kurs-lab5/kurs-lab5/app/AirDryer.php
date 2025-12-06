<?php
require_once('BaseEntity.php');
class AirDryer extends BaseEntity{
    private $model;
    private $vendor;
    private $price;
	private $princOfWork;
	private $sphereOfService;
    private $properties;
    public function __construct($id, $model,$vendor,$price,$princOfWork,$sphereOfService,$properties){
        $this->id=$id;
        $this->model=$model;
        $this->vendor=$vendor;
        $this->price=$price;
        $this->princOfWork=$princOfWork;
        $this->sphereOfService=$sphereOfService;
        $this->properties=$properties;
    }
    public function display(){
        echo $this->id.". ".$this->vendor." ".$this->model."</br>";
        echo "Принцип роботи: <i>".$this->princOfWork."</i></br>";
		echo "Сфера обслуговування: <i>".$this->sphereOfService."</i></br>";
        echo "Ціна: <b>".$this->price."</b> грн</br>";
        echo "<b>Характеристики:</b></br>";
        foreach (json_decode($this->properties) as $propertyName => $propertyValue) {
            echo $propertyName . ": " . $propertyValue . "</br>";
        }
    }
    public function update($model,$vendor,$price,$princOfWork,$sphereOfService,$properties){
        $this->model=$model;
        $this->vendor=$vendor;
        $this->price=$price;
        $this->princOfWork=$princOfWork;
        $this->sphereOfService=$sphereOfService;
        $this->properties=$properties;
    }
    public function __destruct(){
        $this->id=null;
        $this->model=null;
        $this->vendor=null;
        $this->price=null;
        $this->princOfWork=null;
		$this->sphereOfService=null;
        $this->properties=null;
    }
    public function getAsJSON(){
        return '{
            "id": "'.$this->id.'",
            "model": "'.$this->model.'",
            "vendor": "'.$this->vendor.'",
            "price": "'.$this->price.'",
            "princofwork": "'.$this->princOfWork.'",
            "sphereofservice": "'.$this->sphereOfService.'",
            "properties": '.$this->properties.'
        }';
    }
    public function getAsXML(){
        $properties='';
        foreach (json_decode($this->properties) as $propertyName => $propertyValue) {
            $properties.='<property>
                            <name>'.$propertyName.'</name>
                            <value>'.$propertyValue.'</value>
            </property>';
        }
        return '<airdryer>
                    <id>'.$this->id.'</id>
                    <model>'.$this->model.'</model>
                    <vendor>'.$this->vendor.'</vendor>
                    <price>'.$this->price.'</price>
                    <princofwork>'.$this->princOfWork.'</princofwork>
                    <sphereofservice>'.$this->sphereOfService.'</sphereofservice>
                    <properties>'.$properties.'</properties>
                </airdryer>';
    }

    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'model'=>$this->model,
                'vendor'=>$this->vendor,
                'price'=>$this->price,
                'princOfWork'=>$this->princOfWork,
                'sphereOfService'=>$this->sphereOfService,
                'properties'=>$this->properties
                ];
    }
    public function getAsTableRow(){
        $properties="";
        foreach (json_decode($this->properties) as $propertyName => $propertyValue) {
            $properties.= $propertyName . ": " . $propertyValue . "</br>";
        }
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'.$this->model.'</td>
                    <td>'.$this->vendor.'</td>
                    <td>'.$this->princOfWork.'</td>
                    <td>'.$this->sphereOfService.'</td>
                    <td>'.$this->price.'</td>
                    <td>'.$properties.'</td>
                    <td>
                        <a class="btn btn-warning" href="./AirDryers.php?action=update&id='.$this->id.'">Редагувати</a>
                        <a class="btn btn-danger" href="./AirDryers.php?action=delete&id='.$this->id.'">Видалити</a>
                    </td>
                </tr>';
    }
    public function getAsIndexedArray(){
        return [$this->model,$this->vendor,$this->price,$this->princOfWork,$this->sphereOfService,$this->properties];
    }
}
?>