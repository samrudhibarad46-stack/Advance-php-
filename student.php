<?php
//class name student take to properties rollno name mo.num
class student 
{
    public $rollno=27;
    public $name="samrudhi";
    public $mo_no=8158513024;
    public function stud()
    {
        echo $this->rollno;
        echo "<br>";
        echo $this->name;
        echo "<br>";
        echo $this->mo_no;
    }
}
$s1=new student();
$s1->stud();
?>