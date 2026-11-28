<?php

/*
   __invoke() method:
   A magic method that runs automatically when you use an object
   like a function, by writing brackets after it: $object()
*/

class Student {
    public $name;

    public function __construct($n) {
        $this->name = $n;
    }

    // runs when the object is called like a function
    public function __invoke($greeting) {
        echo $greeting . ", " . $this->name . "<br>";
    }
}

$s = new Student("Ali Khan");

$s("Hello");        // Hello, Ali Khan

?>