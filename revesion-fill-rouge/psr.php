<?php
function rpc($p1, $p2)
{
    $cases = [
        ["scissors", "paper", "Player 1 won!"],
        ["paper", "scissors", "player 2 won!"], 
        ["scissors", "rock", "Player 2 won!"],
        ["rock", "scissors", "Player 1 won!"],
        ["paper", "rock", "Player 1 won!"],
        ["rock", "paper", "Player 2 won!"]
    ];

    if ($p1 !== $p2) {
        for ($i = 0; $i < count($cases); $i++) {
            if ($cases[$i][0] === $p1 && $cases[$i][1] === $p2) {
                return $cases[$i][2];
            }
        }
    } else {
        return "Draw!";
    }
}


