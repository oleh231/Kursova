<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
abstract class BaseEntity{
    protected $id;
    public abstract function display();
	public abstract function update($params);
	public function getId(){
		return $this->id;
	}
}
abstract class BaseList{
	protected $lastId;
	protected $list;
	public function __construct(){
		$this->lastId=1;
		$this->list=array();
	}
	public abstract function add($params);
	public function display(){
		for($i=0;$i<count($this->list);$i++){
			$this->list[$i]->display();
		}
	}
	public function update($params){
		for($i=0;$i<count($this->list);$i++){
			if($this->list[$i]->getId()==$params['id']){
				$this->list[$i]->update($params);
				break;
			}
		}
	}
	public function delete($id){
		for($i=0;$i<count($this->list);$i++){
			if($this->list[$i]->getId()==$id){
				array_splice($this->list,$i,1);
				break;
			}
		}
	}
}
class PrincOfWork extends BaseEntity {
    private $name;      
    public function __construct($params){
        $this->id = $params['id'];
        $this->name = $params['name'];
    }
    public function display(){
        echo $this->id.". ".$this->name."</br>";
    }
    public function update($params){
        $this->id = $params['id'];
        $this->name = $params['name'];
    }
    public function __destruct(){
        $this->id = null;
        $this->name = null;
    }
}
class SphereOfService extends BaseEntity{
    private $name;
    public function __construct($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
    }
    public function display(){
        echo $this->id.". ".$this->name."</br>";
    }
    public function update($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
    }
    public function __destruct(){
        $this->id=null;
        $this->name=null;
    }
}
class Property extends BaseEntity{
    private $name;
    private $units;
    public function __construct($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
		$this->units=$params['units'];
    }
    public function display(){
        echo $this->id.". ".$this->name." <i>(".$this->units.")</i></br>";
    }
    public function update($params){
        $this->id=$params['id'];
        $this->name=$params['name'];
		$this->units=$params['units'];
    }
    public function __destruct(){
        $this->id=null;
        $this->name=null;
        $this->units=null;
    }
}
class AirDryer extends BaseEntity{
    private $model;
    private $vendor;
    private $price;
	private $princOfWork;
	private $sphereOfService;
    private $properties;
    public function __construct($params){
        $this->id=$params['id'];
        $this->model=$params['model'];
		$this->vendor=$params['vendor'];
		$this->price=$params['price'];
		$this->princOfWork=$params['princOfWork'];
		$this->sphereOfService=$params['sphereOfService'];
		$this->properties=$params['properties'];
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
    public function update($params){
        $this->id=$params['id'];
        $this->model=$params['model'];
		$this->vendor=$params['vendor'];
		$this->price=$params['price'];
        $this->princOfWork=$params['princOfWork'];
		$this->sphereOfService=$params['sphereOfService'];
		$this->properties=$params['properties'];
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
}
class PrincOfWorkList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new PrincOfWork($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}
class SphereOfServiceList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new SphereOfService($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}
class PropertyList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new Property($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}
class AirDryerList extends BaseList{
	public function add($params){
		$params['id']=$this->lastId;
		$newObj=new AirDryer($params);
		array_push($this->list,$newObj);
		$this->lastId++;
	}
}

$c=new AirDryerList();
$c->add(
	[
		'model'=>'AQUARIA S1 14 P (OS-2062)',
		'vendor'=>'Olimpia Splendid',
		'price'=>'8999',
		'princOfWork'=>'Компресорні',
		'sphereOfService'=>'Побутовий',
		'properties'=>'{"Потужність": "290 Вт", "Площа обслуговування": "65 м<sup>2</sup>", "Вологовидалення": "13.92 л/добу", "Об’єм бака ": "2 л", "Рівень шуму": "40 дБ"}'
	]
);
$c->add(
	[
		'model'=>'WAD-F12L',
		'vendor'=>'WetAir',
		'price'=>'6999',
		'princOfWork'=>'Компресорні',
		'sphereOfService'=>'Побутовий',
		'properties'=>'{"Потужність": "185 Вт", "Площа обслуговування": "20 м<sup>2</sup>", "Вологовидалення": "12 л/добу", "Об’єм бака ": "2 л", "Рівень шуму": "40 дБ"}'
	]
);
$c->display();
$c->update(
	[
		'id'=>'2',
		'model'=>'2E-ID750-50L',
		'vendor'=>'2E',
		'price'=>'20999',
		'princOfWork'=>'Компресорні',
		'sphereOfService'=>'Промисловий',
		'properties'=>'{"Потужність": "750 Вт", "Площа обслуговування": "140 м<sup>2</sup>", "Вологовидалення": "50 л/добу", "Об’єм бака ": "7 л", "Рівень шуму": "56 дБ"}'
	]
);
$c->display();
$c->delete(1);
$c->display();
?>