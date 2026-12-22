<?php
//class name student take to properties rollno name mo.num
class student2 
{
    public $rollno=27;
    public $name="samrudhi";
    public $mo_no=8158513024;
    public function rollno()
    {
        echo "$this->rollno";
    }
    public function name()
    {
        echo "$this->name";
    }
    public function mo_no()
    {
        echo "$this->mo_no";
    }
}
$s1=new student2();
$s1->rollno();
$s1->name();
$s1->mo_no();
?>