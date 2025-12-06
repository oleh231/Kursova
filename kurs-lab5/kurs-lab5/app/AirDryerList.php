<?php
require_once('BaseList.php');
require_once('AirDryer.php');
class AirDryerList extends BaseList{
	public function add($params){
        $this->lastId++;
        $elem=new AirDryer($this->lastId,$params['model'],$params['vendor'],$params['price'],$params['princofwork'],$params['sphereofservice'],$params['properties']);
        array_push($this->list, $elem);
    }
    public function update($params){
        for ($i=0;$i<count($this->list);$i++){
            if($this->list[$i]->getId()==$params['id']){
                $this->list[$i]->update($params['model'],$params['vendor'],$params['price'],$params['princofwork'],$params['sphereofservice'],$params['properties']);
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
            $this->add(['model'=>$row[0], 'vendor'=>$row[1],'price'=>$row[2],'princofwork'=>$row[3],'sphereofservice'=>$row[4],'properties'=>$row[5]]);
        }
        fclose($fp);
    }
}
?>