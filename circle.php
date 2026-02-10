<?php
class circle
{
    public $radius;

    function __construct($r)
    {
       $this->radius=$r;
    }

    function find_circumference()
    {
        return 2*3.14*$this->radius;
    }

     function find_area()
    {
        return 3.14*$this->radius*$this->radius;
    }
}
$radius=7;
$choice=7;
$circle= new circle($radius);
if($choice==77)
    {
        echo"area of circle : {$circle->find_area()}";
    }
elseif($choice==7)
    {
        echo"circumference of circle : {$circle->find_circumference()}";
    }
?>