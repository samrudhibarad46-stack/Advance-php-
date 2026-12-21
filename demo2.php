<?php
//class name is car property model color  (siter) capacity
 //function drive
 class car
 {
     //properties
    public $model='tigor';
    public $color='white';
    public $capacity='4 seter';
     //method
     public function drive()
     {
        echo 'im going to manali';
     }
 } 
 $mycar= new car();
 echo $mycar->model;
 echo '<br>';
 echo $mycar->color;
 echo '<br>';
 echo $mycar->capacity;
 echo '<br>';

echo $mycar->drive();
?>