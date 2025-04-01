<?php
function isIsogram($string)
{
    $word = [];
    $string = strtolower($string);
    for ($i = 0; $i < strlen($string); $i++) {
        for ($j = 0; $j < count($word); $j++) {
            if ($string[$i] == $word[$j]) {
                return false;
            }
        }
        array_push($word, $string[$i]);
    }


    return true;
}

var_dump(isIsogram("brief"));
