<?php

/*
   Conditional function:
   A function that is defined inside an "if" condition.
   It does not exist until the condition becomes true and
   that line of code runs.
*/

$loggedIn = true;

// the function exists only if this condition is true
if ($loggedIn) {
    function welcome() {
        echo "Welcome back!<br>";
    }
}

// we can call it only after the "if" has run
if (function_exists('welcome')) {
    welcome();      // Welcome back!
}

// this one is NOT created, because the condition is false
if (false) {
    function hidden() {
        echo "You will never see this<br>";
    }
}

if (function_exists('hidden')) {
    hidden();
} else {
    echo "The function hidden() does not exist<br>";
}

?>