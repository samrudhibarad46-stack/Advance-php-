<?php
/*class nm car 2 properties model and color fun setCar, argu1 argu2 print
*/ 
class car
{
    public $model;
    public $color;
    public function setCar($Nmodel,$Ncolor)
    {
        $this->model=$Nmodel;
        $this->color=$Ncolor;
        echo $Nmodel;
        echo $Ncolor;

    }
}
$obj=new car();
$obj->setCar("tigor "," black");

?>