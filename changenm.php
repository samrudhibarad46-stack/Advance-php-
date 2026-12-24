<?php
class student
{
    public $name;
    public function setName($newName)
    {
        $this->name=$newName;
        echo $newName;
    }
}
$obj=new student();
$obj->setName("samrudhi");
?>