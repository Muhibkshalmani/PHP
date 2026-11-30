<?php

/*
   Class and object functions (built-in PHP functions that give
   information about classes and objects):

   get_class()               : the class name of an object
   get_parent_class()        : the name of the parent class
   get_class_methods()       : the list of a class's method names
   get_class_vars()          : a class's properties with their DEFAULT values
   get_object_vars()         : an object's properties with their CURRENT values
   get_called_class()        : inside a static method, the class that was called
   get_declared_classes()    : the list of all classes that exist
   get_declared_interfaces() : the list of all interfaces that exist
   get_declared_traits()     : the list of all traits that exist
   class_alias()             : gives a class a second name
*/

interface Payment {}

trait Hello {}

class Person {
    public $name = "Ali";
    public $age = 20;

    public function hello() {}

    public static function whoAmI() {
        return get_called_class();
    }
}

class Student extends Person {
    public function study() {}
}

$s = new Student();
$s->name = "Sara";    // change the value of one property

echo get_class($s) . "<br>";                          // Student
echo get_parent_class($s) . "<br>";                   // Person
echo implode(", ", get_class_methods('Student')) . "<br>";   // study, hello, whoAmI

echo "<pre>";
print_r(get_class_vars('Student'));     // defaults: name = Ali, age = 20
print_r(get_object_vars($s));           // current: name = Sara, age = 20
echo "</pre>";

echo Student::whoAmI() . "<br>";                      // Student

// these three return big lists, so we only check that our own names are in them
echo in_array('Student', get_declared_classes()) ? "Student class exists<br>" : "no<br>";
echo in_array('Payment', get_declared_interfaces()) ? "Payment interface exists<br>" : "no<br>";
echo in_array('Hello', get_declared_traits()) ? "Hello trait exists<br>" : "no<br>";

class_alias('Student', 'Pupil');      // Pupil is now another name for Student
$p = new Pupil();
echo get_class($p) . "<br>";                          // Student

?>