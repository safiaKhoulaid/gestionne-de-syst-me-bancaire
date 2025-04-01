<?php 

$phrase = "";
$mot="";
$mots=[];
function word($phrase){
	global $phrase, $mot, $mots;
	for( $i = 0 ; $i < strlen($phrase) ; $i++){
	if($phrase[$i] != " "){
		$mot += $phrase[$i];
	}
    else{
        if($mot != ""){
            $mots.= $mot;
        }
    }
    return $mots;
}}

function firstWord($phrase){
   $mots = word($phrase);
   return $mots[0];
}

function test($entree , $sortie ,$exepted){
    if($sortie == $exepted)
    {
        return "bravo";
    }
    else{
        return "nullll";
    }

}


$test1 =assert(firstWord("hello safia") === "safia");
$test2 = assert(firstWord("hello safia        ") === "safia");
$test3 = assert(firstWord("    hello      safia     ") === "safia");

echo $test1,$test2,$test3;


