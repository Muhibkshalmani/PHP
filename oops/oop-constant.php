<?php

/*
   Magic constants:
   Built-in constants whose value changes depending on WHERE they are
   used in your code. They always start and end with double underscores,
   and PHP fills in the value for you.
*/

class Student {
    public function show() {
        echo "Class : " . __CLASS__ . "<br>";        // the class name
        echo "Function : " . __FUNCTION__ . "<br>";  // the function name
        echo "Method : " . __METHOD__ . "<br>";      // class and method name
    }
}

echo "Line : " . __LINE__ . "<br>";      // the current line number
echo "File : " . __FILE__ . "<br>";      // the full path of this file
echo "Folder : " . __DIR__ . "<br>";     // the folder of this file

$s = new Student();
$s->show();

?>