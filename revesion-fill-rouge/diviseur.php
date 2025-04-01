<?php 

function diviseur($integer){
    global $div;
     $div = [];
    if($integer > 1){
        for ($i = 2 ; $i < $integer ;$i++){
            if($integer % $i == 0){
            array_push($div , $i);
           
         
            }
        }
        if($div == []){
            return $integer .'is prime';
        }
        else{
            return $div;
        }
    }
    else{
        return "le nombre doit etre strictement superieure  a 1 ";
    }
}

var_dump(diviseur(14));
// var_dump($res);
// foreach($res as $re){
//     echo $re;
// }

