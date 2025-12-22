<?php
require_once('BaseEntity.php');
class SphereOfService extends BaseEntity{
    private $name;
    public function __construct($id, $name){
        $this->id=$id;
        $this->name=$name;
    }
    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'name'=>$this->name
                ];
    }
    public function getAsTableRow(){
        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'.$this->name.'</td>
                    <td>
                        <a class="btn btn-warning" href="./SpheresOfService.php?action=update&id='.$this->id.'">Редагувати</a>
                        <a class="btn btn-danger" href="./SpheresOfService.php?action=delete&id='.$this->id.'">Видалити</a>
                    </td>
                </tr>';
    }
    public function __destruct(){
        $this->id=null;
        $this->name=null;
    }
    public function getAsOption($isSelected){
        if($isSelected){
            return "<option value='$this->id' selected>$this->name</option>";
        } else{
            return "<option value='$this->id'>$this->name</option>";
        }
    }
}