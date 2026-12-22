<?php
class demo
{
    public $txt="hello";
    public function Sayhello()
    {
        echo $this->txt;
    }
}
$myobj=new demo();
$myobj->Sayhello();
?>