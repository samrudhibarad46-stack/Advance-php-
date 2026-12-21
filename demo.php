<?php
class demo
{
    //properties
    public $brand='I-phone';
    public $color='dark blue';
    //method
    public function call()
    {
        echo 'tanvi is calling you';
    }
}
$mymobile= new demo();
echo $mymobile->brand;
echo '<br>';
echo $mymobile->color;
echo '<br>';
echo $mymobile->call();
?>