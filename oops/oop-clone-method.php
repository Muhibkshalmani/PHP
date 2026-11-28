<?php

/*
   __clone() method:
   A magic method that runs automatically on the NEW COPY when you
   copy an object with the "clone" keyword.
   It is used to adjust the copy, for example to change a value.
*/

class Student {
    public $name;

    public function __construct($n) {
        $this->name = $n;
    }

    // runs on the copy, right after cloning
    public function __clone() {
        echo "Object is being cloned...<br>";
        $this->name = $this->name . " (copy)";
    }
}

$s1 = new Student("Ali Khan");

$s2 = clone $s1;     // makes a copy, then __clone() runs on the copy

echo $s1->name . "<br>";    // Ali Khan
echo $s2->name . "<br>";    // Ali Khan (copy)

?>