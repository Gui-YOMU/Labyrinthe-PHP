<?php

$_SESSION["lines"] = 8;
$_SESSION["columns"] = 20;
$_SESSION["grid"] = (createGrid($_SESSION["lines"], $_SESSION["columns"]));

require("./createPath.php");

function createGrid($lines, $columns)
{
    $grid = [];
    for ($i = 0; $i < $lines; $i++) {
        for ($j = 0; $j < $columns; $j++) {
            $grid[$i][$j] = "square";
        }
    }
    return $grid;
}

